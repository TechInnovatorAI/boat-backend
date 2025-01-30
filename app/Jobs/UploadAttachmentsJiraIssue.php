<?php

namespace App\Jobs;

use App\Helpers\JSMHelper;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class UploadAttachmentsJiraIssue implements ShouldQueue {
  use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

  /**
   * Create a new job instance.
   *
   * @return void
   */

  public $attachment = null;
  public $issueKey = null;

  public $tries = 3;
  /**
   * Execute the job.
   *
   * @return void
   */
  public function handle() {
    try {
      $jsm = new JSMHelper(
        env("JSM_URL"),
        env("JSM_TOKEN"),
      );
      $response = $jsm->uploadAttachment($this->issueKey, $this->attachment);
      if (!isset($response[0]['id'])) {
        throw new Exception("File not uploadded", 1);
      }
      unlink($this->attachment);
    } catch (\Throwable $th) {
      $this->release(60 * 2);
    }
  }
}
