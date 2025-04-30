<!DOCTYPE>
<html>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sales report</title>
    <style>
        body {
        /*position: relative;*/
        /*width: 16cm;  */
        /*height: 29.7cm; */
        /*margin: 0 auto; */
        /*color: #555555;*/
        /*background: #FFFFFF; */
        font-family: Arial, sans-serif; 
        font-size: 14px;
        /*font-family: SourceSansPro;*/
        }

        #logo{
        float: left;
        margin-top: 1%;
        margin-left: 2%;
        margin-right: 2%;
        }

        #image{
        width: 100px;
        }

        #data{
        float: left;
        margin-top: 0%;
        margin-left: 2%;
        margin-right: 2%;
        /*text-align: justify;*/
        }

        #header{
        text-align: center;
        margin-left: 10%;
        margin-right: 35%;
        font-size: 15px;
        }

        #fact{
        /*position: relative;*/
        float: right;
        margin-top: 2%;
        margin-left: 2%;
        margin-right: 2%;
        font-size: 20px;
        }

        section{
        clear: left;
        }

        #customer{
        text-align: left;
        }

        #facustomer{
        width: 40%;
        border-collapse: collapse;
        border-spacing: 0;
        margin-bottom: 15px;
        }

        #fac, #fv, #fa{
        color: #FFFFFF;
        font-size: 15px;
        }

        #facustomer thead{
        padding: 20px;
        background: #2183E3;
        text-align: left;
        border-bottom: 1px solid #FFFFFF;  
        }

        #facseller{
        width: 100%;
        border-collapse: collapse;
        border-spacing: 0;
        margin-bottom: 15px;
        }

        #facseller thead{
        padding: 20px;
        background: #2183E3;
        text-align: center;
        border-bottom: 1px solid #FFFFFF;  
        }

        #facitem{
        width: 100%;
        border-collapse: collapse;
        border-spacing: 0;
        margin-bottom: 15px;
        }

        #facitem thead{
        padding: 20px;
        background: #2183E3;
        text-align: center;
        border-bottom: 1px solid #FFFFFF;  
        }

        #thanks{
        text-align: center; 
        }
    </style>
    <body>
        @foreach ($sale as $s)
        <header>
            <div id="logo">
                <img src="img/logo2.png" alt="lvIT" id="image">
            </div>
            <div id="data">
                <p id="header">
                    <b>LVIT</b><br>123 Your Street, Your City, ST 12345<br>Phone:(123) 456-7890<br>Email:no-reply@example.com
                </p>
            </div>            
            <div id="fact">
                <p>{{ $s->receipt_type }}<br>
                {{ $s->receipt_series }}-{{ $s->receipt_number }}</p>
            </div>
        </header>
        <br>
        <section>
            <div>
                <table id="facustomer">
                    <thead>                        
                        <tr>
                            <th id="fac">Customer</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th><p id="customer">Name: {{ $s->name }}<br>
                            {{ $s->document_type }}: {{ $s->document_number }}<br>
                            Address: {{ $s->address }}<br>
                            Phone: {{ $s->phone }}<br>
                            Email: {{ $s->email }}</p></th>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
        @endforeach
        <br>
        <section>
            <div>
                <table id="facseller">
                    <thead>
                        <tr id="fv">
                            <th>SELLER</th>
                            <th>DATE</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>{{ $s->user }}</td>
                            <td>{{ $s->datetime }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
        <br>
        <section>
            <div>
                <table id="facitem">
                    <thead>
                        <tr id="fa">
                            <th>CANT</th>
                            <th>DESCRIPCION</th>
                            <th>PRECIO UNIT</th>
                            <th>DESC.</th>
                            <th>PRECIO TOTAL</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($details as $detail)
                        <tr>
                            <td>{{ $detail->quantity }}</td>
                            <td>{{ $detail->item }}</td>
                            <td>{{ $detail->price }}</td>
                            <td>{{ $detail->discount }}</td>
                            <td>{{ $detail->quantity * $detail->price - $detail->discount }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        @foreach ($sale as $s)
                        <tr>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th>SUBTOTAL</th>
                            <td>$ {{ round($s->total - ($s->total * $s->tax), 2) }}</td>
                        </tr>
                        <tr>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th>Tax</th>
                            <td>$ {{ round($s->total * $s->tax,2) }}</td>
                        </tr>
                        <tr>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th>TOTAL</th>
                            <td>$ {{ $s->total }}</td>
                        </tr>
                        @endforeach
                    </tfoot>
                </table>
            </div>
        </section>
        <br>
        <br>
        <footer>
            <div id="thanks">
                <p><b>Thank you for your purchase!</b></p>
            </div>
        </footer>
    </body>
</html>