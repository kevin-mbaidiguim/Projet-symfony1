<?php
namespace App\service;

use Symfony\Component\HttpFoundation\File\UploadedFile;

interface FileUploader
{
	/**
	 * Upload the given file and return the new filename
	 */
	public function upload(UploadedFile $file): string;
}

