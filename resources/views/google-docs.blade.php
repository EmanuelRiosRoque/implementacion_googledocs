<!DOCTYPE html>
<html>
<head>
    <title>Google Docs Editor</title>

    <style>
        body {
            margin: 0;
            padding: 20px;
            background: #f3f4f6; /* Gris suave */
            font-family: Arial, sans-serif;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
            border: 1px solid #ddd;
        }

        .title {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 15px;
            color: #333;
            text-align: center;
        }

        .doc-frame {
            width: 100%;
            height: 80vh;
            border: none;
            border-radius: 10px;
        }
    </style>

</head>
<body>

    <div class="container">
        <div class="title">Documento Google Docs</div>

        <iframe 
            class="doc-frame" 
            src="https://docs.google.com/document/d/1hC5taYzxjlsmLnvwMXDYkY3EdiLNu7H2JFCYU_6DqZo/edit">
        </iframe>
    </div>

</body>
</html>
