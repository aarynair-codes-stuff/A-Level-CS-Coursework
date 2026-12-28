<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendar</title>
    <link rel="stylesheet" href="calendarteststylesheet.css">
    


</head>
<body>
<h1 id="title">Calendar</h1>

<br><br>
    <div id="calendar-grid">
        <br>
        <table>
            <tr class="calendar-grid-row">
                <td><button onclick="replaceJanuary()" class="calendar-grid-month">January</button></td>
                <td><button onclick="replaceFebruary()" class="calendar-grid-month">February</button></td>
                <td><button onclick="replaceMarch()" class="calendar-grid-month">March</button></td>
                <td><button onclick="replaceApril()" class="calendar-grid-month">April</button></td>
            </tr>

            <tr class="calendar-grid-row">
                <td><button onclick="replaceMay()" class="calendar-grid-month">May</button></td>
                <td><button onclick="replaceJune()" class="calendar-grid-month">June</button></td>
                <td><button onclick="replaceJuly()" class="calendar-grid-month">July</button></td>
                <td><button onclick="replaceAugust()" class="calendar-grid-month">August</button></td>
            </tr>

            <tr class="calendar-grid-row">
                <td><button onclick="replaceSeptember()" class="calendar-grid-month">September</button></td>
                <td><button onclick="replaceOctober()" class="calendar-grid-month">October</button></td>
                <td><button onclick="replaceNovember()" class="calendar-grid-month">November</button></td>
                <td><button onclick="replaceDecember()" class="calendar-grid-month">December</button></td>
            </tr>
        </table>
        <br>
    </div>

    <div id="calendar-container">
        <h2>Select a month</h2>
    </div>

    <br><br><br><br><br><br>

    <h2 id="title" style="text-align:left;">Legend</h2>
    <div id="legend">
        
    </div>
    <script src="calendargeneration.js"></script>
</body>
</html>

