<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Coming Soon</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap 3.3.7 CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Arial', sans-serif;
            background: #007bff; /* Blue background */
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
        }
        .coming-soon-container {
            background: #0056b3; /* Darker blue box */
            color: #ffffff; /* White text */
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0px 5px 20px rgba(0,0,0,0.3);
        }
        .coming-soon-container img {
            max-width: 200px;
            margin-bottom: 30px;
        }
        h1 {
            font-size: 48px;
            margin-bottom: 20px;
        }
        p {
            font-size: 18px;
            margin-bottom: 30px;
        }
        .btn-home {
            font-size: 16px;
            padding: 10px 30px;
            background-color: #ffffff;
            color: #007bff;
            border: none;
            border-radius: 5px;
        }
        .btn-home:hover {
            background-color: #e0e0e0;
            color: #0056b3;
            text-decoration: none;
        }
        .alert {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
        }
    </style>
</head>
<body>

    <div class="coming-soon-container">
        <!-- Optional: logo/image -->
        <!-- <img src="/uploads/comingsoon.png" alt="Coming Soon"> -->

        <h1>Coming Soon!</h1>
        <p>We are working hard to bring you this page. Stay tuned!</p>

        <a href="./" class="btn btn-home">Back to Home</a>
    </div>

    <!-- In-Progress Alert -->
    <div id="inprogress-alert" class="alert alert-info alert-dismissible fade" role="alert" style="display:none;">
      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
      </button>
      <strong>In Progress!</strong> This feature is currently under development.
    </div>

    <!-- jQuery and Bootstrap JS -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

    <!-- Trigger In-Progress Alert on Load -->
    <script>
        $(document).ready(function(){
            $('#inprogress-alert').show().addClass('in');
            setTimeout(function(){
                $('#inprogress-alert').hide().removeClass('in');
            }, 5000);
        });
    </script>

</body>
</html>