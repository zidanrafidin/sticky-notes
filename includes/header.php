<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sticky Notes Board</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        .neo-box {
            border: 4px solid black;
            box-shadow: 8px 8px 0px 0px black;
        }
        .neo-input {
            border: 3px solid black;
            transition: all 0.2s ease-in-out;
        }
        .neo-input:focus {
            outline: none;
            box-shadow: 4px 4px 0px 0px black;
        }
        .neo-button {
            border: 4px solid black;
            box-shadow: 6px 6px 0px 0px black;
            transition: all 0.1s ease-in-out;
        }
        .neo-button:active {
            transform: translate(4px, 4px);
            box-shadow: 0px 0px 0px 0px black;
        }
    </style>
</head>
<body class="bg-yellow-100 text-black font-sans min-h-screen">