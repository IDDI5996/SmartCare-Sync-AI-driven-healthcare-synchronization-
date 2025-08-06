<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fields = ["male", "age", "cigsPerDay", "BPMeds", "prevalentHyp", "diabetes", "totChol", "sysBP", "diaBP", "glucose"];
    $input = [];

    foreach ($fields as $field) {
        if (!isset($_POST[$field]) || !is_numeric($_POST[$field])) {
            die("Invalid input for $field");
        }
        $input[] = floatval($_POST[$field]);
    }

    $jsonInput = escapeshellarg(json_encode($input));
    $pythonPath = "C:\\Users\\IDRISAH\\AppData\\Local\\Programs\\Python\\Python313\\python.exe"; // ✅ replace this path with your actual result
    $command = "\"$pythonPath\" ../model/predict.py $jsonInput 2>&1";
    // ✅ FIX: define $output BEFORE you use it
    $output = shell_exec($command);

    // Debug prints AFTER $output is available
    //echo "<pre>Command: $command</pre>";
    //echo "<pre>Prediction Raw Output:\n$output</pre>";
    //echo "<pre>Output:\n$output</pre>";
    

    // ✅ FIX: Safely extract the prediction number from output
    preg_match('/Prediction:\s*(\d)/', $output, $matches);
    $prediction = $matches[1] ?? '0';

    $result = $prediction === "1"
        ? "⚠️ High risk of heart disease. Please consult a doctor."
        : "✅ Low risk. Stay healthy!";

    echo <<<HTML
    <html><head><script src="https://cdn.tailwindcss.com"></script></head>
    <body class="bg-gray-100 text-gray-800">
    <div class="max-w-md mx-auto mt-10 p-6 bg-white rounded shadow text-center">
      <h2 class="text-2xl font-bold mb-4">Prediction Result</h2>
      <p class="text-lg">$result</p>
      <a href="index.php" class="mt-6 inline-block text-blue-600">Try Again</a>
    </div>
    </body></html>
    HTML;
}
?>
