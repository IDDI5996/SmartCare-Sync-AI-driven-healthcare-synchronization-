import pandas as pd
import numpy as np
import matplotlib.pyplot as plt
import seaborn as sns
import joblib
import os
import time
from sklearn.ensemble import RandomForestClassifier
from sklearn.metrics import classification_report, confusion_matrix, roc_curve, auc
from sklearn.model_selection import train_test_split
from sklearn.preprocessing import StandardScaler

# Configuration
plt.style.use('seaborn-v0_8')
OUTPUT_DIR = 'rf_results'
os.makedirs(OUTPUT_DIR, exist_ok=True)

print("=== Random Forest Binary Classifier ===")
print(f"All results will be saved to: {os.path.abspath(OUTPUT_DIR)}")

# Load data
df = pd.read_csv('Heart_disease_dataset.csv')

# Feature selection
features = ["male", "age", "cigsPerDay", "BPMeds", "prevalentHyp", "diabetes", "totChol", "sysBP", "diaBP", "glucose"]
X = df[features]
y = df["TenYearCHD"]

# Split and scale
X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.3, stratify=y, random_state=42)
scaler = StandardScaler()
X_train_scaled = scaler.fit_transform(X_train)
X_test_scaled = scaler.transform(X_test)

# Train
print("\n[1/3] Training RandomForest Model...")
start_time = time.time()
model = RandomForestClassifier(class_weight='balanced', random_state=42)
model.fit(X_train_scaled, y_train)
training_time = time.time() - start_time
print(f"✓ Training completed in {training_time:.2f} seconds")

# Save model
model_path = os.path.join(OUTPUT_DIR, 'rf_model.sav')
joblib.dump(model, model_path)
print(f"✓ Model saved to: {model_path}")

# Predict
print("\n[2/3] Evaluating model...")
y_prob = model.predict_proba(X_test_scaled)[:, 1]
y_pred = (y_prob > 0.5).astype(int)

# Classification Report
print("\nDetailed Classification Report:")
print(classification_report(y_test, y_pred))

# Confusion Matrix
cm = confusion_matrix(y_test, y_pred)
plt.figure(figsize=(8, 6))
sns.heatmap(cm, annot=True, fmt='d', cmap='Blues', cbar=False)
plt.title('Random Forest Confusion Matrix')
plt.xlabel('Predicted Label')
plt.ylabel('True Label')
cm_path = os.path.join(OUTPUT_DIR, 'rf_confusion_matrix.png')
plt.savefig(cm_path, dpi=300, bbox_inches='tight')
plt.close()
print(f"✓ Confusion matrix saved to: {cm_path}")

# ROC Curve
fpr, tpr, _ = roc_curve(y_test, y_prob)
roc_auc = auc(fpr, tpr)
plt.figure(figsize=(8, 6))
plt.plot(fpr, tpr, color='darkorange', lw=2, label=f'AUC = {roc_auc:.2f}')
plt.plot([0, 1], [0, 1], linestyle='--', color='navy')
plt.xlabel('False Positive Rate')
plt.ylabel('True Positive Rate')
plt.title('Random Forest ROC Curve')
plt.legend(loc='lower right')
roc_path = os.path.join(OUTPUT_DIR, 'rf_roc_curve.png')
plt.savefig(roc_path, dpi=300, bbox_inches='tight')
plt.close()
print(f"✓ ROC curve saved to: {roc_path}")

# Open images automatically
try:
    if os.name == 'nt':
        os.startfile(cm_path)
        os.startfile(roc_path)
    else:
        import subprocess
        subprocess.run(['open', cm_path])
        subprocess.run(['open', roc_path])
except Exception as e:
    print(f"\nNote: Could not auto-open images. Please check the '{OUTPUT_DIR}' folder manually.")
    print(f"Error: {str(e)}")

print("\n=== Process completed successfully! ===")
print(f"Check the '{OUTPUT_DIR}' folder for all results and visualizations")
