<!DOCTYPE html>
<html>
<head>
    <title>Test Login</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 50px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input { padding: 8px; width: 300px; }
        button { padding: 10px 20px; background: #007bff; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h2>Test Login SalesAdm</h2>
    <form action="{{ route('salesadm.login.submit') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" value="akunsales26@gmail.com" required>
        </div>
        <div class="form-group">
            <label>Password:</label>
            <input type="password" name="password" value="amalia2663" required>
        </div>
        <div class="form-group">
            <button type="submit">Login</button>
        </div>
    </form>
    
    @if($errors->any())
        <div style="color: red; margin-top: 20px;">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif
    
    <hr>
    <h3>Quick Links:</h3>
    <ul>
        <li><a href="/test-customer">Test Customer Index (No Auth)</a></li>
        <li><a href="/test-customer-create">Test Customer Create (No Auth)</a></li>
        <li><a href="/salesadm/login">SalesAdm Login</a></li>
        <li><a href="/salesadm">SalesAdm Home</a></li>
    </ul>
</body>
</html>
