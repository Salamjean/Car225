<div>
    <div>Nous avons reçu une demande de réinitialisation du mot de passe de votre compte le {{ $data['time'] }}.</div>
    <div>Demandé depuis IP : {{ $data['ip'] }} en utilisant {{ $data['browser'] }} sur {{ $data['operating_system'] }}
        .</div>
    <div><br></div>
    <div><br></div>
    <div>Le code de récupération de votre compte est : {{ $data['code'] }}</div>
    <br>
    <a href="{{ route('user.password.code.verify') }}">Cliquez ici pour réinitialiser</a>
</div>
<div>
    <div>
        <div><br></div>
    </div>
</div>
<div><br></div>
<div>
    <font color="#cc0000" size="4">Si vous ne souhaitez pas réinitialiser votre mot de passe, veuillez ignorer ce
        message.</font><br>
</div><br>
