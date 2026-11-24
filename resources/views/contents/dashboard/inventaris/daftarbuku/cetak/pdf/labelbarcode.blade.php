<!DOCTYPE html>
<html>

<head>
    <style>
        * {
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 4px 0px;
            width: 100%;
            height: 100%;
            box-sizing: border-box;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            width: 50%;
            text-align: center;
            vertical-align: top;
        }

        img.isbn {
            margin: 0px auto;
            max-width: 110px;
        }

        td h6 {
            margin: 0;
            margin-top: 5px;
            font-size: 8px;
        }

        img.no_inventaris {
            margin: 0px auto;
            max-width: 42px;
        }

        /* .qrcode-container {
            position: relative;
            display: inline-block;
            max-width: 62px;
        }

        .qrcode-container img.qrcode {
            display: block;
            max-width: 100%;
            height: auto;
        }

        .qrcode-container img.logo {
            position: absolute;
            top: 27%;
            left: 50%;
            width: 20%;
            height: auto;
            transform: translate(-50%, 0%);
            pointer-events: none;
        } */
    </style>
</head>

<body>
    <table>
        @foreach ($daftarbukuinventaris as $index => $row)
            <tr>
                <td>
                    <img src="https://barcode.tec-it.com/barcode.ashx?data={{ $row->isbn }}&code=EAN13&translate-esc=on&dpi=150"
                        alt="{{ $row->isbn }}" class="isbn">
                    <h6>{!! nl2br($row->kode_buku) !!}</h6>
                </td>
                <td>
                    <img src="https://barcode.tec-it.com/barcode.ashx?data={{ $row->no_inventaris }}&code=QRCode&translate-esc=on&dpi=&eclevel=L"
                        alt="{{ $row->no_inventaris }}" class="no_inventaris">
                    <h6>Stikes Columbia Asia</h6>
                </td>
            </tr>
        @endforeach
    </table>
</body>

</html>
