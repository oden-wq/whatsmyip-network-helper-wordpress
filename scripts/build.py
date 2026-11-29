from pathlib import Path
from zipfile import ZipFile, ZipInfo, ZIP_DEFLATED
root = Path(__file__).resolve().parents[1]
slug = "whatsmyip-network-helper"
out = root / 'dist' / (slug + '-1.0.0.zip')
out.parent.mkdir(exist_ok=True)
with ZipFile(out, 'w', ZIP_DEFLATED) as archive:
    for name in [slug + '.php', 'template.php', 'uninstall.php', 'readme.txt', 'LICENSE', 'assets/tool.js', 'assets/tool.css']:
        info = ZipInfo(slug + '/' + name)
        info.external_attr = 0o100644 << 16
        info.compress_type = ZIP_DEFLATED
        archive.writestr(info, (root / name).read_bytes())
print(out)
