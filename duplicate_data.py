"""
duplicate_data.py - Duplique les données collectées
Usage: python duplicate_data.py [facteur]
"""

import json
import os
import random
import sys
from datetime import datetime, timedelta

# Configuration
LOG_FILE = r"C:\xampp12\htdocs\banque\Banque-Unity\logs\collector.log"
DUP_FILE = r"C:\xampp12\htdocs\banque\Banque-Unity\logs\collector_duplicate.log"

# Facteur de duplication (par défaut 500)
factor = 500
if len(sys.argv) > 1:
    try:
        factor = int(sys.argv[1])
    except:
        pass

print("="*60)
print(" DUPLICATION DES DONNÉES COLLECTÉES")
print("="*60)

# Vérifier si le fichier existe
if not os.path.exists(LOG_FILE):
    print(f"❌ Fichier introuvable: {LOG_FILE}")
    print("   Collectez d'abord des données en visitant Site 1")
    sys.exit(1)

# Lire les données
with open(LOG_FILE, 'r', encoding='utf-8') as f:
    lines = [line.strip() for line in f if line.strip()]

original_count = len(lines)
print(f"\n📊 Données originales: {original_count} lignes")

if original_count == 0:
    print("❌ Aucune donnée à dupliquer")
    sys.exit(1)

print(f"🔁 Facteur de duplication: {factor}")
print(f"📈 Total après duplication: {original_count * factor} lignes")

# Dupliquer les données
with open(DUP_FILE, 'w', encoding='utf-8') as f:
    for i in range(factor):
        for line in lines:
            try:
                data = json.loads(line)
                
                # Modifier le timestamp pour éviter les doublons exacts
                if 'timestamp' in data:
                    try:
                        ts = datetime.fromisoformat(data['timestamp'].replace(' ', 'T'))
                        new_ts = ts + timedelta(seconds=random.randint(1, 3600))
                        data['timestamp'] = new_ts.strftime('%Y-%m-%d %H:%M:%S')
                    except:
                        pass
                
                # Ajouter un identifiant de duplication
                data['duplicate_id'] = i
                
                # Écrire la ligne
                f.write(json.dumps(data) + '\n')
                
            except json.JSONDecodeError:
                continue
        
        # Afficher la progression
        progress = (i + 1) / factor * 100
        print(f"\rProgression: {progress:.1f}%", end='')

print(f"\n\n✅ Duplication terminée!")
print(f"📁 Fichier créé: {DUP_FILE}")

# Afficher les options
print("\n" + "="*60)
print(" OPTIONS")
print("="*60)
print("\n1. Remplacer le fichier original (PowerShell):")
print(f"   Copy-Item -Path {DUP_FILE} -Destination {LOG_FILE} -Force")
print("\n2. Ajouter au fichier original (PowerShell):")
print(f"   Get-Content {DUP_FILE} | Add-Content {LOG_FILE}")
print("\n3. Entraîner le modèle:")
print("   cd C:\\xampp12\\htdocs\\banque\\CyberShield-AI\\models\\module1_anomaly_detection")
print("   python realtime_module.py train")