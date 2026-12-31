"""Build the installable enrolment plugin from one committed Git tree."""
import hashlib
from pathlib import Path
import re
import subprocess
import sys
import zipfile


def git(*args):
    return subprocess.check_output(['git', *args])


out = Path(sys.argv[1])
out.mkdir(parents=True, exist_ok=True)
commit = git('rev-parse', 'HEAD').decode().strip()
manifest = git('show', commit + ':version.php').decode()
fields = dict(re.findall(r"\$plugin->(component|release)\s*=\s*'([^']+)'\s*;", manifest))
release = fields['release'].lstrip('v')
if fields['component'] != 'enrol_mercadopagocpro' or not re.fullmatch(r'[0-9]+\.[0-9]+\.[0-9]+(?:-[a-z]+\.[0-9]+)?', release):
    raise ValueError('Unexpected Moodle component or release')
if '-rc.' in release and not re.search(r'\$plugin->maturity\s*=\s*MATURITY_RC\s*;', manifest):
    raise ValueError('Expected release candidate maturity')
if '-' not in release and not re.search(r'\$plugin->maturity\s*=\s*MATURITY_STABLE\s*;', manifest):
    raise ValueError('Expected stable maturity for a stable release')
target = out / f'enrol_mercadopagocpro-{release}.zip'
files = git('ls-tree', '-r', '--name-only', commit).decode().splitlines()
with zipfile.ZipFile(target, 'w') as archive:
    for name in files:
        path = Path(name)
        if path.parts[0] not in {
            'classes', 'cli', 'db', 'lang', 'pix', 'templates', 'vendor', 'LICENSE',
            'checkout.php', 'lib.php', 'oauth.php', 'return.php', 'settings.php',
            'styles.css', 'thirdpartylibs.xml', 'transactions.php', 'version.php', 'webhook.php'
        }:
            continue
        if any(part.startswith('.') for part in path.parts):
            continue
        if path.suffix not in {'.php', '.xml', '.svg', '.css', '.mustache'} and name not in {
            'LICENSE', 'vendor/mercadopago/LICENSE', 'vendor/mercadopago/composer.json',
            'vendor/mercadopago/README.md'
        }:
            continue
        entry = zipfile.ZipInfo('mercadopagocpro/' + name)
        entry.external_attr = 0o100644 << 16
        archive.writestr(entry, git('show', commit + ':' + name), compress_type=zipfile.ZIP_DEFLATED)

with zipfile.ZipFile(target) as archive:
    required = {'LICENSE', 'lib.php', 'version.php', 'db/install.xml', 'db/upgrade.php', 'db/tasks.php',
                'lang/en/enrol_mercadopagocpro.php', 'lang/pt_br/enrol_mercadopagocpro.php', 'checkout.php',
                'webhook.php', 'return.php', 'settings.php', 'vendor/mercadopago/composer.json'}
    missing = {'mercadopagocpro/' + name for name in required} - set(archive.namelist())
    if missing or archive.testzip():
        raise ValueError(f'Invalid archive, missing {sorted(missing)}')
checksum = hashlib.sha256(target.read_bytes()).hexdigest() + '  ' + target.name + '\n'
(out / (target.name + '.sha256')).write_text(checksum)
(out / 'SHA256SUMS').write_text(checksum)
print(checksum.strip())
