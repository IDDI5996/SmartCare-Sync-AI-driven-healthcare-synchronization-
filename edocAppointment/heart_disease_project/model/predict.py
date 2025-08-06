import joblib
import sys
import json
import pandas as pd
import os

# Get current file directory
base_dir = os.path.dirname(os.path.abspath(__file__))
model_path = os.path.join(base_dir, 'Ensembling_Model_For_disease_checker.sav')

# Load model from full path
model = joblib.load(model_path)

columns = ["male", "age", "cigsPerDay", "BPMeds", "prevalentHyp", "diabetes", "totChol", "sysBP", "diaBP", "glucose"]
features = json.loads(sys.argv[1])

# features = [1, 100, 80, 1, 1, 1, 300, 200, 200, 200]

print("Input received:", features)
df = pd.DataFrame([features], columns=columns)

prediction = model.predict(df)
print("Prediction:", prediction[0])
