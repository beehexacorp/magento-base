<?php
/**
 * Copyright © Beehexa All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Beehexa\Base\Setup\Patch\Data;

use Magento\Framework\App\Config\Storage\WriterInterface;
use Magento\Framework\FlagManager;
use Magento\Framework\Setup\Patch\DataPatchInterface;

/**
 * Clean up data left behind by the removed "Fetching Beehexa's News" feature.
 */
class RemoveNewsFeedData implements DataPatchInterface
{
    private const FLAG_CODE_SAVED_POST = 'beehexa_last_post_data';
    private const XML_CONFIG_NEWS_ENABLE = 'beehexa/news/enable';

    /**
     * @var FlagManager
     */
    private FlagManager $flagManager;

    /**
     * @var WriterInterface
     */
    private WriterInterface $configWriter;

    /**
     * @param FlagManager $flagManager
     * @param WriterInterface $configWriter
     */
    public function __construct(FlagManager $flagManager, WriterInterface $configWriter)
    {
        $this->flagManager = $flagManager;
        $this->configWriter = $configWriter;
    }

    /**
     * @inheritDoc
     */
    public function apply(): self
    {
        $this->flagManager->deleteFlag(self::FLAG_CODE_SAVED_POST);
        $this->configWriter->delete(self::XML_CONFIG_NEWS_ENABLE);
        return $this;
    }

    /**
     * @inheritDoc
     */
    public static function getDependencies(): array
    {
        return [];
    }

    /**
     * @inheritDoc
     */
    public function getAliases(): array
    {
        return [];
    }
}
