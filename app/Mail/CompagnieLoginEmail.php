<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CompagnieLoginEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $companies;
    public $password;

    /**
     * Créer une nouvelle instance de classe
     *
     * @param  $companies
     * @param  $password
     * @return void
     */
    public function __construct($companies, $password)
    {
        $this->companies = $companies;
        $this->password = $password;
    }

    /**
     * Construire le message de l'e-mail.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('admin.companies.sendemail')
                    ->subject('Information de compte')
                    ->with([
                        'name' => $this->companies->name,
                        'username' => $this->companies->username,
                        'password' => $this->password,
                    ]);
    }
}
