"""Build installable Moodle archives from committed files only (Python 3)."""
import hashlib
import pathlib
import subprocess
import sys
import zipfile

out = pathlib.Path(sys.argv[1])
out.mkdir(parents=True, exist_ok=True)
files = subprocess.check_output(['git', 'ls-tree', '-r', '--name-only', 'HEAD']).decode().splitlines()
checks = []
for component, version, prefix in [('enrol_mercadopagocpro', '1.1.2-dev.1', ''),
                                   ('block_mpaccess', '0.1.1', 'companion/mpaccess/')]:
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
            if rel.startswith('tests/'):
                continue
            data = subprocess.check_output(['git', 'show', 'HEAD:' + path])
            entry = zipfile.ZipInfo(root + '/' + rel)
            entry.external_attr = 0o100644 << 16
            archive.writestr(entry, data, compress_type=zipfile.ZIP_DEFLATED)
        if prefix:
            archive.writestr(zipfile.ZipInfo(root + '/LICENSE'), subprocess.check_output(['git', 'show', 'HEAD:LICENSE']))
    with zipfile.ZipFile(target) as archive:
        manifest = archive.read(root + '/version.php')
        if archive.testzip() or component.encode() not in manifest or version.encode() not in manifest:
            raise ValueError(target)
        print(target.name, len(archive.namelist()))
    checks.append(hashlib.sha256(target.read_bytes()).hexdigest() + '  ' + target.name)
(out / 'SHA256SUMS').write_text('\n'.join(checks) + '\n')
