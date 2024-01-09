<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <title></title>
    <link rel="stylesheet" href="{{ asset('pdf.css') }}" type="text/css">
    <link href='http://fonts.googleapis.com/css?family=Lato&subset=latin,latin-ext' rel='stylesheet' type='text/css'>
</head>
<body>
<h1>KSIĄŻKA BANKOWA</h1>
<div>
    <span style="text-align: right">Saldo początkowe</span>
    <span>0,00 zł</span>
</div>
<div class="table table-bordered">
    <div>
        <div class="first-row">
            <div>
                <b>L.p.</b>
            </div>
            <div>
                <b>Data</b>
            </div>
            <div class="desc-column">
                <b>Opis<br>
                Numer <br>
                    dokumentu</b>
            </div>
            <div class="rotate-90">
                <b>Składka programowa</b>
            </div>
            <div class="rotate-90">
                <b>Koszt obsługi</b>
            </div>
            <div class="rotate-90">
                <b>Wpłaty/wypłaty</b>
            </div>
            <div class="rotate-90">
                <b>Dotacja KO</b>
            </div>
            <div class="rotate-90">
                <b>Dotacja</b>
            </div>
            <div class="rotate-90">
                <b>Darowizny</b>
            </div>
            <div class="rotate-90">
                <b>Środki własne</b>
            </div>
            <div class="rotate-90">
                <b>Środki poobozowe</b>
            </div>
            <div class="rotate-90">
                <b>WPŁYWY RAZEM</b>
            </div>
            <div class="rotate-90">
                <b>WYDATKI RAZEM</b>
            </div>
            <div class="rotate-90">
                <b>Wyposażenie</b>
            </div>
            <div class="rotate-90">
                <b>Materiały</b>
            </div>
            <div class="rotate-90">
                <b>Wyżywienie</b>
            </div>
            <div class="rotate-90">
                <b>Usługi</b>
            </div>
            <div class="rotate-90">
                <b>Transport</b>
            </div>
            <div class="rotate-90">
                <b>Delegacje</b>
            </div>
            <div class="rotate-90">
                <b>Zakwaterowanie</b>
            </div>
            <div class="rotate-90">
                <b>Wynagrodzenia</b>
            </div>
        </dic>

    @foreach($invoices as $invoice)
        <div>
            <div>
                {{ $loop->index }}
            </div>
            <div>
                {{ $invoice['date'] }}
            </div>
            <div>
                {{ $invoice['description'] }}<br>
                {{ $invoice['number'] }}
            </div>
            <div>
                {{ $invoice['due'] }}
            </div>
            <div>
                {{ $invoice['service_percentage'] }}
            </div>
            <div>
                {{ $invoice['atm'] }}
            </div>
            <div>
                {{ $invoice['grant_ko'] }}
            </div>
            <div>
                {{ $invoice['grant'] }}
            </div>
            <div>
                {{ $invoice['donation'] }}
            </div>
            <div>
                {{ $invoice['own_money'] }}
            </div>
            <div>
                {{ $invoice['carry_over'] }}
            </div>
            <div>
                W
            </div>
            <div>
                Wy
            </div>
            <div>
                {{ $invoice['equipment'] }}
            </div>
            <div>
                {{ $invoice['material'] }}
            </div>
            <div>
                {{ $invoice['maintenance'] }}
            </div>
            <div>
                {{ $invoice['service'] }}
            </div>
            <div>
                {{ $invoice['transport'] }}
            </div>
            <div>
                {{ $invoice['delegation'] }}
            </div>
            <div>
                {{ $invoice['accommodation'] }}
            </div>
            <div>
                {{ $invoice['salary'] }}
            </div>
        </div>
    @endforeach
    </div>
</div>
</body>
</html>
