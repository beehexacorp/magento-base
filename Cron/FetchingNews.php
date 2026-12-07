<?php
/*
 * Copyright © 2022 Beehexa All rights reserved.
 * See COPYING.txt for license details.
 */

namespace Beehexa\Base\Cron;

use Beehexa\Base\Helper\Data;
use Beehexa\Base\Model\Message\AdminNotifierInterface;
use Beehexa\Base\Model\PostManagement;
use Psr\Log\LoggerInterface;

class FetchingNews
{
    /**
     * @var PostManagement
     */
    protected PostManagement $postManagement;

    /**
     * @var AdminNotifierInterface
     */
    protected AdminNotifierInterface $notifier;

    /**
     * @var Data
     */
    protected Data $helper;

    /**
     * @var LoggerInterface
     */
    protected LoggerInterface $logger;

    /**
     * @param AdminNotifierInterface $notifier
     * @param PostManagement         $postManagement
     * @param Data                   $helper
     * @param LoggerInterface        $logger
     */
    public function __construct(
        AdminNotifierInterface $notifier,
        PostManagement         $postManagement,
        Data                   $helper,
        LoggerInterface        $logger
    ) {
        $this->postManagement = $postManagement;
        $this->notifier = $notifier;
        $this->helper = $helper;
        $this->logger = $logger;
    }

    /**
     * Fetching new message
     *
     * @return void
     */
    public function fetchNewMessage(): void
    {
        if (!$this->helper->isEnabled()) {
            return;
        }
        try {
            $newestPost = $this->postManagement->getTheNewestPost();
        } catch (\Exception $e) {
            $this->logger->info('Beehexa news: could not fetch posts', ['error' => $e->getMessage()]);
            return;
        }
        if ($newestPost && $newestPost->getId()) {
            $this->postManagement->savePost($newestPost);
            $this->notifier->push($newestPost);
        }
    }
}
