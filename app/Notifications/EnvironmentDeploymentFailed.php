<?php

namespace App\Notifications;

use App\Models\Deployment;
use App\Models\DeploymentEnvironment;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EnvironmentDeploymentFailed extends Notification
{
    public function __construct(
        public Deployment $deployment,
        public DeploymentEnvironment $deploymentEnvironment,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $env = $this->deploymentEnvironment->environment?->name ?? 'an environment';

        return (new MailMessage)
            ->subject("[ReleaseTrack] {$this->deployment->deployment_no} failed on {$env}")
            ->line("Deployment {$this->deployment->deployment_no} - {$this->deployment->title} was marked as FAILED on {$env}.")
            ->line('Remarks: '.($this->deploymentEnvironment->remarks ?: 'None'))
            ->action('View deployment', route('user.deployments.show', $this->deployment));
    }
}
