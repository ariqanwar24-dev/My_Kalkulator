<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator</title>
    <style>
    </style>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="calc-body">
    <div id="display">0</div>

    <div class="grid">
        <button class="btn-orange" onclick="hapusSemua()">C</button>
        <button class="btn-operator" onclick="tambahKarakter('%')">%</button>
        <button class="btn-operator" onclick="hapusSatu()">⌫</button>
        <button class="btn-operator" onclick="tambahKarakter('/')">÷</button>
        
        <button class="btn-number" onclick="tambahKarakter('7')">7</button>
        <button class="btn-number" onclick="tambahKarakter('8')">8</button>
        <button class="btn-number" onclick="tambahKarakter('9')">9</button>
        <button class="btn-operator" onclick="tambahKarakter('*')">×</button>

        <button class="btn-number" onclick="tambahKarakter('4')">4</button>
        <button class="btn-number" onclick="tambahKarakter('5')">5</button>
        <button class="btn-number" onclick="tambahKarakter('6')">6</button>
        <button class="btn-operator" onclick="tambahKarakter('-')">−</button>

        <button class="btn-number" onclick="tambahKarakter('1')">1</button>
        <button class="btn-number" onclick="tambahKarakter('2')">2</button>
        <button class="btn-number" onclick="tambahKarakter('3')">3</button>
        <button class="btn-operator" onclick="tambahKarakter('+')">+</button>

        <button class="btn-number" onclick="tambahKarakter('0')">0</button>
        <button class="btn-number" onclick="tambahKarakter('.')">,</button>
        <button class="btn-equal" onclick="hitungHasil()">=</button>
    </div>
</div>

<script src="kalkulator.js"></script>
</body>
</html>