<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class Verification extends Mailable {
  use Queueable, SerializesModels;

  /**
   * Create a new message instance.
   *
   * @return void
   */
  public $shortLink = null;

  public function __construct($shortLink) {
    $this->shortLink = $shortLink;
  }

  /**
   * Build the message.
   *
   * @return $this
   */
  public function build() {
    return $this->view('admin.mail_validate_email')->subject('Email Verification');
  }
}
