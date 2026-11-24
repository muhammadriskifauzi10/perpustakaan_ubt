<!DOCTYPE html>
<html>

<head>
    <style>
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
            padding: 8px;
            width: 50%;
            text-align: center;
            vertical-align: top;
        }

        td>.full-border {
            border: 2px solid black;
        }

        td img {
            margin: 0px auto;
            max-width: 65px;
        }

        td h6 {
            margin: 0;
            margin-top: 5px;
            font-size: 12px;
        }

        .secondary {
            color: grey;
        }
    </style>
</head>

<body>
    <table>
        @foreach ($daftarbukuinventaris as $index => $row)
            @if ($index % 2 == 0)
                <tr>
            @endif
            <td>
                <div class="full-border">
                    <h6 class="secondary">PERPUSTAKAAN</h6>
                    <h6>STIKES COLUMBIA ASIA</h6>
                    <br>
                    <br>
                    <h6>{!! nl2br($row->kode_buku) !!}</h6>
                </div>
            </td>
            @if ($index % 2 == 1)
                </tr>
            @endif
        @endforeach
        @if (count($daftarbukuinventaris) % 2 != 0)
            </tr>
        @endif
    </table>
</body>

</html>
