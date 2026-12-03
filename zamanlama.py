"""macOS LaunchAgent kurulumu. Aynı zamanlama tekrar kurulabilir."""
import argparse
import os
from pathlib import Path
import plistlib
import subprocess
import shutil

parser = argparse.ArgumentParser(description='Her gün günlük ve cuma haftalık rapor zamanlaması')
parser.add_argument('--hour', type=int, choices=range(24), default=18)
parser.add_argument('--minute', type=int, choices=range(60), default=0)
parser.add_argument('--remove', action='store_true')
args = parser.parse_args()
root = Path(__file__).resolve().parent
domain = f'gui/{os.getuid()}'
folder = Path.home() / 'Library' / 'LaunchAgents'
folder.mkdir(exist_ok=True)
for mode, days in [('daily', range(7)), ('weekly', [5])]:
    label = 'local.ekiprapor.' + mode
    path = folder / (label + '.plist')
    if path.exists():
        subprocess.run(['launchctl','bootout',domain,str(path)],check=False)
    if args.remove:
        path.unlink(missing_ok=True)
        continue
    herd_php = Path.home() / 'Library/Application Support/Herd/bin/php84'
    php = os.getenv('SEYIR_PHP') or (str(herd_php) if herd_php.is_file() else shutil.which('php'))
    if not php:
        raise SystemExit('PHP bulunamadı. SEYIR_PHP yolunu ayarlayın.')
    command = [php, str(root/'laravel'/'artisan'), 'seyir:rapor', mode]
    command.extend(['--sync', '--send', '--previous-day'] if mode == 'daily' else ['--sync'])
    config = dict(Label=label,ProgramArguments=command,
                  StartCalendarInterval=[dict(Weekday=d,Hour=args.hour,Minute=args.minute) for d in days],
                  StandardErrorPath=str(root/'zamanlama-hata.log'),StandardOutPath=str(root/'zamanlama.log'))
    path.write_bytes(plistlib.dumps(config))
    subprocess.run(['launchctl','bootstrap',domain,str(path)],check=True)
    print(label, 'kuruldu')
