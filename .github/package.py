"""Build installable Moodle archives from committed files only (Python 3)."""
import hashlib
import pathlib
import re
import subprocess
import sys
import zipfile

out = pathlib.Path(sys.argv[1])
out.mkdir(parents=True, exist_ok=True)
files = subprocess.check_output(['git', 'ls-tree', '-r', '--name-only', 'HEAD']).decode().splitlines()
checks = []
for component, version, prefix in [('enrol_mercadopagocpro', '1.1.2-rc.2', ''),
                                   ('block_mpaccess', '0.3.1-rc.2', 'companion/mpaccess/')]:
    root = component.split('_', 1)[1]
    target = out / f'{component}-{version}.zip'
    with zipfile.ZipFile(target, 'w') as archive:
        for path in files:
            if not path.startswith(prefix):
                continue
            rel = path[len(prefix):]
            if not prefix and rel.split('/')[0] not in {
                'classes', 'cli', 'db', 'lang', 'pix', 'templates', 'vendor', 'LICENSE',
                'checkout.php', 'lib.php', 'oauth.php', 'return.php', 'settings.php',
                'styles.css', 'thirdpartylibs.xml', 'transactions.php', 'version.php', 'webhook.php'
            }:
                continue
            if prefix and rel.split('/')[0] not in {
                'block_mpaccess.php', 'classes', 'db', 'lang', 'refunds.php', 'settings.php', 'version.php'
            }:
                continue
            if any(part.startswith('.') for part in rel.split('/')):
                continue
            if pathlib.PurePosixPath(rel).suffix not in {
                '.php', '.xml', '.svg', '.css', '.mustache'
            } and rel not in {
                'LICENSE', 'vendor/mercadopago/LICENSE', 'vendor/mercadopago/composer.json',
                'vendor/mercadopago/README.md'
            }:
                continue
            data = subprocess.check_output(['git', 'show', 'HEAD:' + path])
            entry = zipfile.ZipInfo(root + '/' + rel)
            entry.external_attr = 0o100644 << 16
            archive.writestr(entry, data, compress_type=zipfile.ZIP_DEFLATED)
        if prefix:
            archive.writestr(zipfile.ZipInfo(root + '/LICENSE'), subprocess.check_output(['git', 'show', 'HEAD:LICENSE']))
    with zipfile.ZipFile(target) as archive:
        manifest = archive.read(root + '/version.php').decode()
        fields = dict(re.findall(r"\$plugin->(component|release)\s*=\s*'([^']+)'\s*;", manifest))
        if fields.get('component') != component or fields.get('release', '').lstrip('v') != version:
            raise ValueError(f'Incorrect component or release in {target}')
        if not re.search(r'\$plugin->maturity\s*=\s*MATURITY_RC\s*;', manifest):
            raise ValueError(f'Expected release candidate maturity in {target}')
        required = {'LICENSE', 'version.php', 'db/install.xml', f'lang/en/{component}.php'}
        if prefix:
            required.update({'block_mpaccess.php', 'refunds.php', 'db/tasks.php', 'db/messages.php'})
        else:
            required.update({'lib.php', 'checkout.php', 'webhook.php', 'vendor/mercadopago/composer.json'})
        missing = {root + '/' + name for name in required} - set(archive.namelist())
        if missing or archive.testzip():
            raise ValueError(f'Invalid ZIP {target}, missing {sorted(missing)}')
        print(target.name, len(archive.namelist()))
    checks.append(hashlib.sha256(target.read_bytes()).hexdigest() + '  ' + target.name)
(out / 'SHA256SUMS').write_text('\n'.join(checks) + '\n')
