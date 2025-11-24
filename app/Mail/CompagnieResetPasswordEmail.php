<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CompagnieResetPasswordEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $compagnie;
    public $password;

    /**
     * Créer une nouvelle instance de classe
     *
     * @param  App\Models\Compagnie  $compagnie
     * @return void
     */
    public function __construct($compagnie, $password)
    {
        $this->compagnie = $compagnie;
        $this->password = $password;
    }

    /**
     * Construire le message de l'e-mail.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('admin.companies.resetdefaultpassword')
                    ->subject('Réinitialisaation mot de passe')
                    ->with([
                        'name' => $this->compagnie->name,
                        'single' => $this->compagnie->single,
                        'username' => $this->compagnie->username,
                        'password' => $this->password,
                    ]);
    }
}
