import pandas as pd
from sklearn.ensemble import RandomForestClassifier
import joblib

# Load data
df = pd.read_csv('Heart_disease_dataset.csv')

# New order of features:
features = ["male", "age", "cigsPerDay", "BPMeds", "prevalentHyp", "diabetes", "totChol", "sysBP", "diaBP", "glucose"]
X = df[features]
y = df["TenYearCHD"]

# Train with class balance
model = RandomForestClassifier(class_weight='balanced', random_state=42)
model.fit(X, y)

# Save
joblib.dump(model, 'Ensembling_Model_For_disease_checker.sav')
print("✅ Model trained using new feature order")
