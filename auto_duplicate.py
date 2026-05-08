"""
auto_duplicate.py - Duplication automatique si pas assez de données
"""

import json
import os
import random
import sys
from datetime import datetime, timedelta

LOG_FILE = r"C:\xampp12\htdocs\banque\Banque-Unity\logs\collector.log"
MIN_SAMPLES = 100

print("="*60)
print(" VÉRIFICATION AUTOMATIQUE DES DONNÉES")
print("="*60)

if not os.path.exists(LOG_FILE):
    print("❌ Aucune donnée trouvée")
    sys.exit(1)

with open(LOG_FILE, 'r', encoding='utf-8') as f:
    lines = [line.strip() for line in f if line.strip()]

current = len(lines)
print(f"\n📊 Données actuelles: {current}")

if current >= MIN_SAMPLES:
    print(f"✅ Assez de données (≥ {MIN_SAMPLES})")
    sys.exit(0)

# Calculer le facteur nécessaire
factor = (MIN_SAMPLES // current) + 1
print(f"⚠️ Pas assez de données, duplication x{factor}...")

# Créer un fichier temporaire
TEMP_FILE = LOG_FILE + ".tmp"

with open(TEMP_FILE, 'w', encoding='utf-8') as f:
    for i in range(factor):
        for line in lines:
            try:
                data = json.loads(line)
                
                if 'timestamp' in data:
                    try:
                        ts = datetime.fromisoformat(data['timestamp'].replace(' ', 'T'))
                        new_ts = ts + timedelta(seconds=random.randint(1, 3600))
                        data['timestamp'] = new_ts.strftime('%Y-%m-%d %H:%M:%S')
                    except:
                        pass
                
                data['duplicate_id'] = i
                f.write(json.dumps(data) + '\n')
                
            except json.JSONDecodeError:
                continue
        
        progress = (i + 1) / factor * 100
        print(f"\rProgression: {progress:.1f}%", end='')

print("\n")

# Remplacer l'original
os.replace(TEMP_FILE, LOG_FILE)

new_count = factor * current
print(f"✅ Données dupliquées: {current} → {new_count} lignes")