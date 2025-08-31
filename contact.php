<!DOCTYPE html>
<html>
<head>
    <title>Contact Us</title>
    <style>
        body {
            font-family: Arial;
            background-color: #0B0B45;
            margin-top:120px;
        }
        .form-container {
           background-color: black;
            max-width: 500px;
            margin: 50px auto;
            padding: 30px;
            border-radius: 10px;
            color:white;
            box-shadow: 0 0 10px gray;
        }
        input, textarea {
            width: 100%;
            padding: 10px;
            margin: 10px 0px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size:20px;
        }
        button {
            background-color: green;
            color: white;
            padding: 10px;
            border: none;
            width: 100%;
            border-radius: 5px;
            font-size:30px
        }
        button:hover{
            background-color:orange;
        }
        .cu{
            font-weight:bold;
            font-size:40px;
            text-align:center;
            color:blue;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2 class="cu">Contact Us</h2>
    <form class="frm">
        <label>Your Name:</label>
        <input type="text" name="name" placeholder="Enter your name">
        
        <label>Your Email:</label>
        <input type="email" name="email" placeholder="Enter your email">
        
        <label>Message:</label>
        <textarea name="message" rows="5" placeholder="Write something..."></textarea>
        
        <button type="submit">Send</button>
    </form>
</div>

</body>
</html>
