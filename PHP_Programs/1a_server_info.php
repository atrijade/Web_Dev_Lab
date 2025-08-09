<!DOCTYPE html>
<html>
<head>
    <title>Server Information</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .info-table { border-collapse: collapse; width: 100%; }
        .info-table th, .info-table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .info-table th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2>Server Information</h2>
    <table class="info-table">
        <tr>
            <th>Server Property</th>
            <th>Value</th>
        </tr>
        <tr>
            <td>Server Name</td>
            <td><?php echo $_SERVER['SERVER_NAME']; ?></td>
        </tr>
        <tr>
            <td>Server Software</td>
            <td><?php echo $_SERVER['SERVER_SOFTWARE']; ?></td>
        </tr>
        <tr>
            <td>Server Protocol</td>
            <td><?php echo $_SERVER['SERVER_PROTOCOL']; ?></td>
        </tr>
        <tr>
            <td>Gateway Interface (CGI)</td>
            <td><?php echo $_SERVER['GATEWAY_INTERFACE']; ?></td>
        </tr>
        <tr>
            <td>Server Port</td>
            <td><?php echo $_SERVER['SERVER_PORT']; ?></td>
        </tr>
        <tr>
            <td>Document Root</td>
            <td><?php echo $_SERVER['DOCUMENT_ROOT']; ?></td>
        </tr>
        <tr>
            <td>Request Method</td>
            <td><?php echo $_SERVER['REQUEST_METHOD']; ?></td>
        </tr>
        <tr>
            <td>Request URI</td>
            <td><?php echo $_SERVER['REQUEST_URI']; ?></td>
        </tr>
    </table>
</body>
</html>
