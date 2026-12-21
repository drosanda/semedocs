<?php
Class Seme_Email {
  public $log;

  public function __construct() {}

  public function from($from_email_address[, $name='']): Seme_Email {}

  public function to($to_email_address[, $name='']): Seme_Email {}

  public function subject($title_or_subject_email): Seme_Email {}

  public function text($ascii_text): Seme_Email {}

  public function html($html_content): Seme_Email {}

  public function send(): Seme_Email {}

  public function template($file_template_php): Seme_Email {}

  public function replacer($array_of_string): Seme_Email {}

  public function attachment_add($filepath[, $filename='']): Seme_Email {}

  public function attachment_clear(): Seme_Email {}

  public function getLog(): string {}

  public function preview(): void {}
}
