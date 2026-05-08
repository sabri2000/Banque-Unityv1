import pandas as pd 
import numpy as np
from datetime import datetime, timedelta
import random
def calculate_severity(row):
    """Calcule la sévérité basée sur les métriques """
    
    # NE PAS utiliser de règles IF/ELSE déterministes
    # À la place, utiliser une approche probabiliste + bruit
    
    # 1. Base score aléatoire selon le type d'attaque (implicite dans les features)
    base_score = 0
    
    # 2. Ajouter des contributions PROBABILISTES (pas déterministes)
    # Par exemple: 70% de chance que requests_per_second > 5000 ajoute 40 points
    if row['requests_per_second'] > 5000 and random.random() < 0.7:
        base_score += 40
    elif row['requests_per_second'] > 1000 and random.random() < 0.6:
        base_score += 20
    
    # 3. Ajouter du bruit aléatoire
    if row['response_time_ms'] > 5000 and random.random() < 0.8:
        base_score += random.choice([20, 30, 40])  # Pas toujours 30
    
    # 4. SQLi : probabilité conditionnelle
    if row['sql_error_count'] > 10 and random.random() < 0.9:
        base_score += random.choice([40, 50, 60])  # Variable
    elif row['sql_error_count'] > 5 and random.random() < 0.7:
        base_score += random.choice([20, 25, 30])
    
    # 5. Pattern score avec bruit
    if row['suspicious_pattern_score'] > 0.8 and random.random() < 0.85:
        base_score += random.randint(30, 50)
    
    # 6. Brute Force : avec incertitude
    if row['failed_login_per_min'] > 20 and random.random() < 0.95:
        base_score += random.choice([50, 60, 70])
    elif row['failed_login_per_min'] > 10 and random.random() < 0.8:
        base_score += random.choice([25, 30, 35])
    
    # 7. Défacement : pas toujours détecté
    if row['Content_hash_change'] and random.random() < 0.9:
        base_score += random.choice([60, 70, 80])
    
    # 8. Banque : avec variation
    if row['beneficiary_risk'] > 0.8 and random.random() < 0.95:
        base_score += random.choice([70, 80, 90])
    elif row['beneficiary_risk'] > 0.5 and random.random() < 0.8:
        base_score += random.choice([35, 40, 45])
    
    # 9. Ajouter du bruit final (important !)
    noise = random.randint(-10, 10)
    final_score = max(0, base_score + noise)
    
    # 10. Convertir avec un peu d'aléatoire
    if final_score >= 80:
        # Parfois High au lieu de Critical
        return random.choices(['Critical', 'High'], weights=[80, 20])[0]
    elif final_score >= 50:
        # Parfois Medium au lieu de High
        return random.choices(['High', 'Medium', 'Critical'], weights=[70, 20, 10])[0]
    elif final_score >= 20:
        # Parfois Low au lieu de Medium
        return random.choices(['Medium', 'Low', 'High'], weights=[80, 15, 5])[0]
    else:
        # Parfois Medium au lieu de Low
        return random.choices(['Low', 'Medium'], weights=[90, 10])[0]
def generate_coherant_data(n_lines=1000):
    data=[]
    
    for i in range(n_lines):
        #choisie aléatoirement le type d'attaque
        attack_type=random.choices( ['Normal', 'DDoS', 'SQLi', 'Bruteforce', 'Defacement', 'Banking'],
                                     weights=[0.6,0.1,0.1,0.1,0.05,0.05])[0]
        
        
        row= {'attack_type': attack_type}
        
         
        
        
        #afectons la valeur cohérente selon le type de l'attaque 
        if attack_type == 'Normal':
            row.update({
                'Timestamp': (datetime.now() - timedelta(minutes=random.randint(0, 10080))).strftime('%Y-%m-%d %H:%M:%S'),
                'Source_ip':f"192.168.1.{random.randint(1, 255)}",
                'Target_url': random.choice(["/","/login.php","/sign_in.php","/Dashboard.php","/virement.php","/historique_trans.php","/2FA.php","/logout.php","/index.php" ]),
                'requests_per_second':random.randint(0,1000),
                'bandwidth_kbps':random.randint(0,1000),
                'response_time_ms': random.randint(50,500),
                'error_rate_5min':random.uniform(0.0, 0.02),
                'Country_count': random.randint(0,5),
                'affected_endpoint': random.choice(["/","/login.php","/sign_in.php","/Dashboard.php","/virement.php","/historique_trans.php","/2FA.php","/logout.php","/index.php"]),
                'parameter_name': random.choice([None,"page","sort","category","filter","search","view","format"]),
                'http_method':random.choices(["GET", "POST", "PUT", "DELETE"])[0],
                'sql_error_count': random.randint(0,5),
                'response_size_variation':random.uniform(0.8,1.2 ),
                'suspicious_pattern_score':random.uniform(0,0.3 ),
                'geo_velocity_alerts':False,
                'failed_login_per_min':random.randint(0,2),
                'account_lockouts':random.randint(0,2),
                'critical_files_changed':False,
                'Content_hash_change':False,
                'File_modification':False,
                'suspicious_file_uploads':False,
                 'beneficiary_risk':random.uniform(0.0,0.3),
                'payment_channel': random.choice(["Web", "Mobile", "Branch", "ATM"]),
                'Transaction_amount':random.uniform(10, 9000),
                'transaction_velocity':random.uniform(1.0, 10.0),
                'device_fingerprint_change':random.choices([True, False], weights=[95, 5])[0],#chnagement rare
                'severity':""
            })
            row['severity'] = calculate_severity(row)
            
        elif attack_type == 'DDoS':
            row.update({
                'Timestamp': (datetime.now() - timedelta(minutes=random.randint(0, 10080))).strftime('%Y-%m-%d %H:%M:%S'),
                'Source_ip':f"192.168.1.{random.randint(1, 255)}",
                'Target_url':random.choice([ "/login_process.php","/sign_in_process.php","/virement_process.php","/2FA_process.php","/historique_trans.php","/Dashboard.php","/send_mailer.php"]) ,
                'requests_per_second':random.randint(1000,10000000),
                'bandwidth_kbps' :random.randint(1000,1000000),
                'response_time_ms' :random.randint(500,10000) ,
                'error_rate_5min':random.uniform(0.3, 0.9),
                'Country_count':random.randint(5,1000),
                'affected_endpoint': random.choice(["/", "/login_process.php","/sign_in_process.php","/virement_process.php","/2FA_process.php","/historique_trans.php","/Dashboard.php","/send_mailer.php"]),
                'parameter_name':random.choice([None,"page","limit","offset","cache","nocache","session_id"]),
                'http_method':random.choices(["GET", "POST", "HEAD"],weights=[80, 15, 5] )[0],
                'sql_error_count':random.randint(0,5),
                'response_size_variation':random.uniform(0.8,1.2 ),
                'suspicious_pattern_score':random.uniform(0,0.3 ),
                'geo_velocity_alerts':True,
                'failed_login_per_min':random.randint(0,2),
                'account_lockouts':random.randint(0,2),
                'critical_files_changed':False,
                'Content_hash_change':False,
                'File_modification':False,
                'suspicious_file_uploads':False,
                 'beneficiary_risk':random.uniform(0.0,0.3),
                'payment_channel': random.choice(["Web", "Mobile", "Branch", "ATM"]),
                'Transaction_amount':random.uniform(10, 9000),
                'transaction_velocity':random.uniform(1.0, 10.0),
                'device_fingerprint_change':random.choices([True, False], weights=[95, 5])[0],#chnagement rare
                'severity':""
            })
            row['severity'] = calculate_severity(row)
        
        elif attack_type == 'SQLi':
            row.update({
                'Timestamp': (datetime.now() - timedelta(minutes=random.randint(0, 10080))).strftime('%Y-%m-%d %H:%M:%S'),
                'Source_ip':f"192.168.1.{random.randint(1, 255)}",
                'Target_url':random.choice(["/login_process.php", "/sign_in_process.php", "/virement_process.php,/historique_trans.php"]),
                'requests_per_second':random.randint(0,1000) ,
                'bandwidth_kbps' :random.randint(0,1000),
                'response_time_ms' :random.randint(50,500) ,
                'error_rate_5min':random.uniform(0.05, 0.3),
                'Country_count':random.randint(0,5),
                'affected_endpoint': random.choice(["/login_process.php", "/sign_in_process.php", "/virement_process.php","/historique_trans.php" ]),
                'parameter_name': random.choice(["username","password","search","q","id","email","user_id","product_id","sort"]),
                'http_method': random.choices(["POST", "GET"],weights=[70, 30] )[0],
                'sql_error_count': random.randint(5,10000),
                'response_size_variation':random.uniform(2,10000),
                'suspicious_pattern_score':random.uniform(0.7,1),
                'geo_velocity_alerts':False,
                'failed_login_per_min':random.randint(0,2),
                'account_lockouts':random.randint(0,2),
                'critical_files_changed':False,
                'Content_hash_change':False,
                'File_modification':False,
                'suspicious_file_uploads':False,
                'beneficiary_risk':random.uniform(0.0,0.3),
                'payment_channel': random.choice(["Web", "Mobile", "Branch", "ATM"]),
                'Transaction_amount':random.uniform(10, 9000),
                'transaction_velocity':random.uniform(1.0, 10.0),
                'device_fingerprint_change':random.choices([True, False], weights=[95, 5])[0],#chnagement rare
                'severity':""
            })
            row['severity'] = calculate_severity(row)
            
        elif attack_type == 'Bruteforce':
            row.update({
                'Timestamp': (datetime.now() - timedelta(minutes=random.randint(0, 10080))).strftime('%Y-%m-%d %H:%M:%S'),
                'Source_ip':f"192.168.1.{random.randint(1, 255)}",
                'Target_url':random.choice(["/login.php", "/login_process.php", "/2FA.php"]),
                'requests_per_second':random.randint(0,1000),
                'bandwidth_kbps' :random.randint(0,1000) ,
                'response_time_ms' :random.randint(50,500) ,
                'error_rate_5min':random.uniform(0.4, 0.8),
                'Country_count':random.randint(0,5),
                'affected_endpoint': random.choice(["/login.php", "/login_process.php", "/2FA.php"]),
                'parameter_name':random.choice(["username","password","email","login","user"]),
                'http_method':random.choices(["POST", "GET"],weights=[90, 10] )[0],
                'sql_error_count':random.randint(0,5) ,
                'response_size_variation':random.uniform(0.8,1.2 ),
                'suspicious_pattern_score':random.uniform(0,0.3 ),
                'geo_velocity_alerts':False,
                'failed_login_per_min':random.randint(3,100000),
                'account_lockouts':random.randint(2,100000),
                'critical_files_changed':False,
                'Content_hash_change':False,
                'File_modification':False,
                'suspicious_file_uploads':False,
                'beneficiary_risk':random.uniform(0.0,0.3),
                'payment_channel': random.choice(["Web", "Mobile", "Branch", "ATM"]),
                'Transaction_amount':random.uniform(10, 9000),
                'transaction_velocity':random.uniform(1.0, 10.0),
                'device_fingerprint_change':random.choices([True, False], weights=[95, 5])[0],#chnagement rare
                'severity':""
        })
            row['severity'] = calculate_severity(row)
            
        elif attack_type == 'Defacement':
            row.update({
                'Timestamp': (datetime.now() - timedelta(minutes=random.randint(0, 10080))).strftime('%Y-%m-%d %H:%M:%S'),
                'Source_ip':f"192.168.1.{random.randint(1, 255)}",
                'Target_url':random.choice(["/","/index.php","/Dashboard.php"]),
                'requests_per_second':random.randint(0,1000) ,
                'bandwidth_kbps' :random.randint(0,1000) ,
                'response_time_ms' :random.randint(50,500) ,
                'error_rate_5min':random.uniform(0.0, 0.05),
                'Country_count':random.randint(0,5),
                'affected_endpoint': random.choice(["/","/index.php","/includes/","/templates/","/Dashboard.php"]),
                'parameter_name': random.choice(["file","content","title","template","theme","upload","path"]),
                'http_method':random.choices(["POST", "PUT", "GET"],weights=[60, 30, 10])[0],
                'sql_error_count': random.randint(0,5),
                'response_size_variation':random.uniform(0.8,1.2 ),
                'suspicious_pattern_score':random.uniform(0,0.3 ),
                'geo_velocity_alerts':False,
                'failed_login_per_min': random.randint(0,2),
                'account_lockouts':random.randint(0,2),
                'critical_files_changed':True,
                'Content_hash_change':True,
                'File_modification':True,
                'suspicious_file_uploads':True,
                'beneficiary_risk':random.uniform(0.0,0.3),
                'payment_channel': random.choice(["Web", "Mobile", "Branch", "ATM"]),
                'Transaction_amount':random.uniform(10, 9000),
                'transaction_velocity':random.uniform(1.0, 10.0),
                'device_fingerprint_change':random.choices([True, False], weights=[95, 5])[0],#chnagement rare
                'severity':""
            })
            row['severity'] = calculate_severity(row)
            
            
        elif attack_type == 'Banking':
            row.update({
                'Timestamp': (datetime.now() - timedelta(minutes=random.randint(0, 10080))).strftime('%Y-%m-%d %H:%M:%S'),
                'Source_ip':f"192.168.1.{random.randint(1, 255)}",
                'Target_url':random.choice(["/virement.php", "/virement_process.php", "/Dashboard.php"]),
                'requests_per_second':random.randint(0,1000),
                'bandwidth_kbps' :random.randint(0,1000) ,
                'response_time_ms' :random.randint(50,500) ,
                'error_rate_5min':random.uniform(0.1, 0.4),
                'Country_count':random.randint(0,5),
                'affected_endpoint' : random.choice(["/virement.php", "/virement_process.php", "/Dashboard.php" ]),
                'parameter_name':random.choice(["amount","recipient","account","currency","description","RIB","cvv"]),
                'http_method':random.choices(["POST", "PUT"],weights=[80, 20])[0],
                'sql_error_count':random.randint(0,5) ,
                'response_size_variation':random.uniform(0.8,1.2 ),
                'suspicious_pattern_score':random.uniform(0,0.3 ),
                'geo_velocity_alerts':True,
                'failed_login_per_min':random.randint(0,2),
                'account_lockouts':random.randint(0,2),
                'critical_files_changed':False,
                'Content_hash_change':False,
                'File_modification':False,
                'suspicious_file_uploads':False,
                'beneficiary_risk':random.uniform(0.7, 1.0),
                'payment_channel': random.choices(["Mobile", "Web"], weights=[60, 40])[0],
                'Transaction_amount':random.uniform(500, 10000),
                'transaction_velocity':random.uniform(20, 100),
                'device_fingerprint_change':random.choices([True, False], weights=[80, 20])[0],
                'severity':""
            })
            
            row['severity'] = calculate_severity(row)
            
            
        data.append(row)
    return pd.DataFrame(data)


df = generate_coherant_data(5000)
df.to_csv('coherent_dataset.csv', index=False)