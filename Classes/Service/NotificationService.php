<?php
namespace DWenzel\T3events\Service;

use DWenzel\T3events\Configuration\ConfigurationManagerTrait;
use DWenzel\T3events\Domain\Model\Notification;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use TYPO3\CMS\Core\Mail\Mailer;
use TYPO3\CMS\Core\Mail\MailMessage;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\View\ViewFactoryData;
use TYPO3\CMS\Core\View\ViewFactoryInterface;
use TYPO3\CMS\Core\View\ViewInterface;
use TYPO3\CMS\Extbase\Configuration\ConfigurationManagerInterface;
use TYPO3\CMS\Extbase\Domain\Model\FileReference;
use TYPO3\CMS\Extbase\Reflection\ObjectAccess;

/**
 * Class NotificationService
 *
 * @package DWenzel\T3events\Service
 */
class NotificationService
{
    use ConfigurationManagerTrait;

    public function __construct(
        private readonly ViewFactoryInterface $viewFactory,
        private readonly Mailer $mailer,
    ) {
    }

    /**
     * Notify using the given data
     *
     * @param array<mixed> $variables
     * @param array<mixed>|null $attachments
     */
    public function notify(string $recipient, string $sender, string $subject, string $templateName, ?string $folderName, ?string $format = null, array $variables = [], ?array $attachments = null): bool
    {
        $templateView = $this->buildTemplateView($templateName, $format, $folderName);
        $templateView->assignMultiple($variables);
        $body = $templateView->render();
        $recipient = GeneralUtility::trimExplode(',', $recipient, true);

        /** @var MailMessage $message */
        $message = GeneralUtility::makeInstance(MailMessage::class);
        $message->setTo($recipient)
            ->setFrom($sender)
            ->setSubject($subject);

        if ($format === 'plain') {
            $message->text($body);
        } else {
            $message->html($body);
        }

        if ($attachments) {
            foreach ($attachments as $attachment) {
                $this->buildAttachmentFromTemplate($attachment, $message);
            }
        }
        return $this->sendMessage($message);
    }

    /**
     * Renders the body of a notification using a given template
     *
     * @param array<mixed> $variables
     */
    public function render(string $templateName, ?string $folderName = null, ?string $format = null, array $variables = []): string
    {
        $templateView = $this->buildTemplateView($templateName, $format, $folderName);
        $templateView->assignMultiple($variables);

        return $templateView->render();
    }

    /**
     * Sends a prepared notification
     * Returns true on success and false on failure.
     */
    public function send(Notification $notification): bool
    {
        /** @var MailMessage $message */
        $message = GeneralUtility::makeInstance(MailMessage::class);
        $recipients = GeneralUtility::trimExplode(',', (string)$notification->getRecipient(), true);

        $message->setTo($recipients)
            ->setFrom($notification->getSenderEmail(), $notification->getSenderName())
            ->setSubject($notification->getSubject());

        if ($notification->getFormat() === 'plain') {
            $message->text($notification->getBodytext());
        } else {
            $message->html($notification->getBodytext());
        }

        /** @var FileReference $file */
        foreach ($notification->getAttachments() as $file) {
            // attach the local file: a public URL is not a path and does not
            // exist for files of non-public storages
            $resource = $file->getOriginalResource();
            $message->attachFromPath(
                $resource->getForLocalProcessing(false),
                $resource->getName(),
                $resource->getMimeType()
            );
        }
        $isSent = $this->sendMessage($message);
        if ($isSent) {
            $notification->setSentAt(new \DateTime());
        }

        return $isSent;
    }

    /**
     * Sends the message with the mailer.
     * Returns true if the transport accepted the message.
     */
    protected function sendMessage(MailMessage $message): bool
    {
        try {
            $this->mailer->send($message);
        } catch (TransportExceptionInterface) {
            return false;
        }

        return $this->mailer->getSentMessage() !== null;
    }

    /**
     * Get a template view
     * Uses the given template name
     *
     * @param null|string $format Format for content. Default is html
     */
    protected function buildTemplateView(string $templateName, ?string $format = null, ?string $folderName = null): ViewInterface
    {
        return $this->viewFactory->create(new ViewFactoryData(
            templateRootPaths: $this->getTemplateRootPaths(),
            partialRootPaths: $this->getPartialRootPaths(),
            layoutRootPaths: $this->getLayoutRootPaths(),
            templatePathAndFilename: $this->getTemplatePathAndFileName($templateName, $folderName),
            format: $format === 'plain' ? 'txt' : null,
        ));
    }

    /**
     * @param array<mixed> $data An array containing data for attachment generation
     */
    protected function buildAttachmentFromTemplate(array $data, MailMessage $message): void
    {
        $attachmentView = $this->buildTemplateView(
            $data['templateName'],
            null,
            $data['folderName']
        );
        $attachmentView->assignMultiple($data['variables']);
        $content = $attachmentView->render();
        $message->attach(
            $content,
            $data['fileName'],
            $data['mimeType']
        );
    }

    /**
     * Get template path and file name: the template in the template root
     * paths (view.templateRootPaths, highest key first) or, for earlier
     * configurations, in view.templateRootPath.
     *
     * @param string $templateName File name (without extension)
     * @param string|null $folderName Optional folder name, default 'Email'
     */
    protected function getTemplatePathAndFileName(string $templateName, ?string $folderName = null): string
    {
        $folderName ??= 'Email';
        $fileName = $folderName . '/' . $templateName . '.html';
        $templateRootPaths = $this->getTemplateRootPaths();
        krsort($templateRootPaths);
        foreach ($templateRootPaths as $templateRootPath) {
            $path = GeneralUtility::getFileAbsFileName(rtrim((string)$templateRootPath, '/') . '/' . $fileName);
            if ($path !== '' && is_file($path)) {
                return $path;
            }
        }
        $extbaseFrameworkConfiguration = $this->configurationManager->getConfiguration(ConfigurationManagerInterface::CONFIGURATION_TYPE_FRAMEWORK);
        $templateRootPath = GeneralUtility::getFileAbsFileName((string)($extbaseFrameworkConfiguration['view']['templateRootPath'] ?? ''));

        return $templateRootPath . $fileName;
    }

    /**
     * Get the layout root paths from framework configuration
     *
     * @return array<mixed>
     */
    protected function getLayoutRootPaths(): array
    {
        $extbaseFrameworkConfiguration = $this->configurationManager->getConfiguration(ConfigurationManagerInterface::CONFIGURATION_TYPE_FRAMEWORK);
        $viewConfig = $extbaseFrameworkConfiguration['view'] ?? [];
        return is_array($viewConfig) ? ($viewConfig['layoutRootPaths'] ?? []) : [];
    }

    /**
     * Get the template root paths from framework configuration
     *
     * @return array<mixed>
     */
    protected function getTemplateRootPaths(): array
    {
        $extbaseFrameworkConfiguration = $this->configurationManager->getConfiguration(ConfigurationManagerInterface::CONFIGURATION_TYPE_FRAMEWORK);
        $viewConfig = $extbaseFrameworkConfiguration['view'] ?? [];
        return is_array($viewConfig) ? ($viewConfig['templateRootPaths'] ?? []) : [];
    }

    /**
     * Get the partial root paths from framework configuration
     *
     * @return array<mixed>
     */
    protected function getPartialRootPaths(): array
    {
        $extbaseFrameworkConfiguration = $this->configurationManager->getConfiguration(ConfigurationManagerInterface::CONFIGURATION_TYPE_FRAMEWORK);
        $viewConfig = $extbaseFrameworkConfiguration['view'] ?? [];
        return is_array($viewConfig) ? ($viewConfig['partialRootPaths'] ?? []) : [];
    }

    /**
     * Clones a given notification
     */
    public function duplicate(Notification $oldNotification): Notification
    {
        /** @var Notification $notification */
        $notification = GeneralUtility::makeInstance(Notification::class);
        $accessibleProperties = ObjectAccess::getSettablePropertyNames($notification);
        foreach ($accessibleProperties as $property) {
            ObjectAccess::setProperty(
                $notification,
                $property,
                $oldNotification->_getProperty($property));
        }

        return $notification;
    }
}
