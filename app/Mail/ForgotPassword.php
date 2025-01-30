<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ForgotPassword extends Mailable {
  use Queueable, SerializesModels;

  /**
   * Create a new message instance.
   *
   * @return void
   */
  public $shortLink = null;
  public $userName = null;

  public function __construct($shortLink, $userName) {
    $this->subject('PURI Password Reset Request');

    $this->shortLink = $shortLink;
    $this->userName = $userName;
  }

  /**
   * Build the message.
   *
   * @return $this
   */
  public function build() {
    return $this->view('admin.mail_forget_password');
  }
}
