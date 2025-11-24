<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Email</title>
  <style>
    /* Reset some default styles */
    body,
    body * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: Arial, sans-serif;
      line-height: 1.4;
    }

    /* Main email container */
    .email-container {
      max-width: 600px;
      margin: 0 auto;
      padding: 20px;
    }

    /* Header */
    .header {
      text-align: center;
      margin-bottom: 20px;
    }

    /* Content */
    .content {
      background-color: #f4f4f4;
      padding: 20px;
    }

    /* Footer */
    .footer {
      text-align: center;
      margin-top: 20px;
    }
    .text-footer {
        color: red !important;
    }
    .name{
        font-weight: bold;
    }
    .text-color {
        color: green;
        font-size: 24px;
    }
    .c_name{
        color: blue;
    }
  </style>
</head>

<body>
  <div class="email-container">
    <div class="header">
        <img src="{{ getImage('assets/compagnie/images/logo/'. $companies->logo) }}" width="50" alt="">
        <h1>Félicitation --<span class="c_name">{{ @$companies->name }}</span>-- </h1>
    </div>

    <div class="content">
      <p class="text-color">Votre compte à été crée avec succès.</p>

      <br/>
      <h4>Accès au compte : {{ @$companies->single }}</h4>
      <br/>
      <p><span class="name">Nom d'utilisateur :</span> {{ @$companies->username }}</p>
      <p><span class="name">Mot de passe :</span> {{ @$password }}</p>
    </div>

    <div class="footer">
        <p class="text-footer">Car225 vous remercie !</p>
    </div>
  </div>
</body>

</html>
