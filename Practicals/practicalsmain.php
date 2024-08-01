<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Practicals</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 0 auto;
            padding: 2rem;
        }

        h1 {
            text-align: center;
            margin-bottom: 2rem;
        }

        form {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
        }

        input[type="number"] {
            padding: 0.5rem;
            width: 100%;
        }

        select {
            padding: 0.5rem;
            width: 100%;
        }

        input[type="submit"] {
            grid-column: 1 / 3;
            margin-top: 2rem;
        }

        #result {
            margin-top: 2rem;
            padding: 1rem;
            border: 1px solid #ccc;
            border-radius: 0.5rem;
            background-color: #f9f9f9;
        }
    </style>
    
</head>
<body>
    <h1>Practicals</h1>
    <form id="marks-form" action="practicals.php" method="post" enctype="multipart/form-data">
    
    <label for="marks">Marks:</label><input type="file" name="marks_file" required>
    
    <label for="marks">Mapping:</label>
    <input type="file" name="mapping_file" required>
        <label for="marks">Total Marks:</label>
        <input type="number" id="marks" name="marks" required>

        <label for="targetPercentage">Target Percentage:</label>
        <select id="targetPercentage" name="targetPercentage">
            <?php for ($i = 50; $i <= 100; $i += 10) : ?>
                <option value="<?php echo $i; ?>"><?php echo $i; ?>%</option>
            <?php endfor; ?>
        </select>


        <label for="upperRange">Upper Range:</label>
        <select id="upperRange" name="upperRange">
            <?php for ($i = 50; $i <= 100; $i += 10) : ?>
                <option value="<?php echo $i; ?>"><?php echo $i; ?>%</option>
            <?php endfor; ?>
        </select>
        
        <label for="lowerRange">Lower Range:</label>
        <select id="lowerRange" name="lowerRange">
            <?php for ($i = 50; $i <= 100; $i += 10) : ?>
                <option value="<?php echo $i; ?>"><?php echo $i; ?>%</option>
            <?php endfor; ?>
        </select>

        

        <input type="submit" value="Submit">
    </form>

    <div id="result"></div>

    
</body>

<script>
        const form = document.getElementById('marks-form');
        const resultDiv = document.getElementById('result');

        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData(form);
            fetch('practicals.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then((data) => {
                resultDiv.innerHTML = data;
            })
            .catch((error) => {
                console.error(error);
            });
        });
    </script>
</html>