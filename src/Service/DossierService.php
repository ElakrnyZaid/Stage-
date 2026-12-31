<?php
namespace App\Service;

use App\Entity\Candidature;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class DossierService
{
    public function __construct(
        private MailerInterface $mailer,
        #[Autowire('%kernel.project_dir%/var/cv')] private string $directory,
        #[Autowire('%env(CV_ACCESS_CODE)%')] private string $password,
        #[Autowire('%env(bool:NOTIFY_MAIL)%')] private bool $enabled,
    ) {}

    public function allowed(string $code): bool
    {
        return $this->password!=='' && hash_equals($this->password,$code);
    }

    public function upload(UploadedFile $file): string
    {
        $name=bin2hex(random_bytes(20)).'.pdf';
        $file->move($this->directory,$name);
        return $name;
    }

    public function path(?string $name): ?string
    {
        return preg_match('/^[a-f0-9]{40}\.pdf$/D',(string)$name) ? $this->directory.'/'.$name : null;
    }

    public function remove(?string $name): void
    {
        if (($path=$this->path($name)) && is_file($path)) @unlink($path);
    }

    public function notify(Candidature $item,bool $new): void
    {
        if (!$this->enabled) return;
        try {
            $message=(new Email())->from('stages@example.com')->to($item->getEmailCandidat())
                ->subject($new?'Candidature reçue':'Changement de statut')
                ->text('Votre candidature pour '.$item->getOffreStage()->getTitre().' · '.$item->getStatut());
            $this->mailer->send($message);
        } catch (\Throwable $exception) {
            error_log('StageFlow : notification indisponible.');
        }
    }
}