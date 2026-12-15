<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Label Inventaris Buku</title>

    <style>
        @page {
            size: A4 portrait;
            margin: 8mm;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        td {
            width: 33.333%;
            padding: 3mm;
            vertical-align: middle;
        }

        .label {
            height: 28mm;
            border: 1px dashed #999;
            padding: 2mm;
            text-align: center;
            vertical-align: middle;
        }

        .barcode img {
            width: 100%;
            height: 18mm;
        }

        .kode-buku {
            font-size: 11pt;
            font-weight: bold;
            margin-top: 2mm;
            text-align: center;
        }
    </style>
</head>

<body>

    <table>
        @foreach ($daftarInventaris->chunk(3) as $baris)
            <tr>
                @foreach ($baris as $item)
                    <td>
                        <div class="label">
                            <div class="barcode">
                                <img src="{{ $item->barcode }}" alt="Barcode Inventaris">
                            </div>

                            <div class="kode-buku">
                                {{ $item->buku->kode_buku ?? '-' }}
                            </div>
                        </div>
                    </td>
                @endforeach

                @for ($i = $baris->count(); $i < 3; $i++)
                    <td></td>
                @endfor
            </tr>
        @endforeach
    </table>

</body>

</html>
