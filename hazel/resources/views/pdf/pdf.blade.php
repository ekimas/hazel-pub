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
<h1>KSIĄŻKA FINANSOWA</h1>
<table>
    <tbody>
        <tr>
            <td colspan="12" style="text-align: right">Saldo początkowe</td>
            <td colspan="9">0,00 zł</td>
        </tr>
    </tbody>
</table>
<table class="table table-bordered">
    <tbody>
        <tr class="first-row">
            <td style="width:2%">
                <b>L.p.</b>
            </td>
            <td style="width:8%">
                <b>Data</b>
            </td>
            <td style="width:6%">
                <b>Opis<br>
                Numer <br>
                    dokumentu</b>
            </td>
            <td class="rotate-90">
                <div>
                    <b>Składka programowa</b>
                </div>
            </td>
            <td class="rotate-90">
                <div><b>Koszt obsługi</b></div>
            </td>
            <td class="rotate-90">
                <div><b>Wpłaty/wypłaty</b></div>
            </td>
            <td class="rotate-90">
                <div><b>Dotacja KO</b></div>
            </td>
            <td class="rotate-90">
                <div><b>Dotacja</b></div>
            </td>
            <td class="rotate-90">
                <div><b>Darowizny</b></div>
            </td>
            <td class="rotate-90">
                <div><b>Środki własne</b></div>
            </td>
            <td class="rotate-90">
                <div><b>Środki poobozowe</b></div>
            </td>
            <td class="rotate-90">
                <div><b>WPŁYWY RAZEM</b></div>
            </td>
            <td class="rotate-90">
                <div><b>WYDATKI RAZEM</b></div>
            </td>
            <td class="rotate-90">
                <div><b>Wyposażenie</b></div>
            </td>
            <td class="rotate-90">
                <div><b>Materiały</b></div>
            </td>
            <td class="rotate-90">
                <div><b>Wyżywienie</b></div>
            </td>
            <td class="rotate-90">
                <div><b>Usługi</b></div>
            </td>
            <td class="rotate-90">
                <div><b>Transport</b></div>
            </td>
            <td class="rotate-90">
                <div><b>Delegacje</b></div>
            </td>
            <td class="rotate-90">
                <div><b>Zakwaterowanie</b></div>
            </td>
            <td class="rotate-90">
                <div><b>Wynagrodzenia</b></div>
            </td>
        </tr>

    @foreach($invoices as $invoice)
        <tr>
            <td>
                {{ $loop->index }}
            </td>
            <td>
                {{ $invoice['date'] }}
            </td>
            <td>
                {{ $invoice['description'] }}<br>
                {{ $invoice['number'] }}
            </td>
            <td>
                @if ($invoice['due'] == 0)
                    -
                @else
                    {{ $invoice['due'] }}
                @endif
            </td>
            <td>
                @if ($invoice['service_percentage'] == 0)
                    -
                @else
                    {{ $invoice['service_percentage'] }}
                @endif
            </td>
            <td>
                {{ $invoice['atm'] }}
            </td>
            <td>
                {{ $invoice['grant_ko'] }}
            </td>
            <td>
                {{ $invoice['grant'] }}
            </td>
            <td>
                {{ $invoice['donation'] }}
            </td>
            <td>
                {{ $invoice['own_money'] }}
            </td>
            <td>
                {{ $invoice['carry_over'] }}
            </td>
            <td>
                W
            </td>
            <td>
                Wy
            </td>
            <td>
                {{ $invoice['equipment'] }}
            </td>
            <td>
                {{ $invoice['material'] }}
            </td>
            <td>
                {{ $invoice['maintenance'] }}
            </td>
            <td>
                {{ $invoice['service'] }}
            </td>
            <td>
                {{ $invoice['transport'] }}
            </td>
            <td>
                {{ $invoice['delegation'] }}
            </td>
            <td>
                {{ $invoice['accommodation'] }}
            </td>
            <td>
                {{ $invoice['salary'] }}
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
</body>
</html>
