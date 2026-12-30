<?php

declare(strict_types=1);

namespace Ict\SendPulse\Model;

use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Framework\DataObject;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\UrlInterface;
use Magento\Store\Model\StoreManagerInterface;

/**
 * Product variables of the SendPulse default events (Purchase, Abandoned cart) for one order or cart line
 *
 * The default events use the Standard data structure, which holds a single product, so for orders and carts
 * with several products only the line with the highest row total is sent.
 */
class ProductData
{
    public const PRODUCT_NAME = 'product_name';
    public const PRODUCT_ID = 'product_id';
    public const PRODUCT_LINK = 'product_link';
    public const PRODUCT_PRICE = 'product_price';
    public const PRODUCT_IMG_URL = 'product_img_url';

    /**
     * @param ProductRepositoryInterface $productRepository
     * @param StoreManagerInterface $storeManager
     * @param Formatter $formatter
     */
    public function __construct(
        private readonly ProductRepositoryInterface $productRepository,
        private readonly StoreManagerInterface $storeManager,
        private readonly Formatter $formatter
    ) {
    }

    /**
     * Product variables of the line with the highest row total; empty array when there are no lines
     *
     * @param DataObject[] $items Order items or quote items; child lines of configurable/bundle products are skipped
     * @param int $storeId
     * @return array
     */
    public function getMainItemVariables(array $items, int $storeId): array
    {
        $mainItem = null;
        foreach ($items as $item) {
            if ($item->getParentItemId() || $item->getParentItem()) {
                continue;
            }
            if ($mainItem === null || (float)$item->getRowTotal() > (float)$mainItem->getRowTotal()) {
                $mainItem = $item;
            }
        }

        return $mainItem === null ? [] : $this->getVariables($mainItem, $storeId);
    }

    /**
     * Product variables of one line; empty values are left out
     *
     * @param DataObject $item
     * @param int $storeId
     * @return array
     */
    private function getVariables(DataObject $item, int $storeId): array
    {
        $product = $this->getProduct((int)$item->getProductId(), $storeId);
        $variables = [
            // Names may contain HTML entities (e.g. "&trade;"); the email template needs the plain text.
            // No framework equivalent decodes named entities, so the native function is used here.
            // phpcs:ignore Magento2.Functions.DiscouragedFunction
            self::PRODUCT_NAME => html_entity_decode((string)$item->getName(), ENT_QUOTES | ENT_HTML5, 'UTF-8'),
            self::PRODUCT_ID => (int)$item->getProductId(),
            self::PRODUCT_LINK => $product ? (string)$product->getProductUrl() : '',
            self::PRODUCT_PRICE => $this->formatter->formatPrice($item->getPrice()),
            self::PRODUCT_IMG_URL => $product ? $this->getImageUrl($product, $storeId) : '',
        ];

        return array_filter($variables, static fn ($value) => $value !== '' && $value !== 0);
    }

    /**
     * Product in the given store, null when it no longer exists
     *
     * @param int $productId
     * @param int $storeId
     * @return ProductInterface|null
     */
    private function getProduct(int $productId, int $storeId): ?ProductInterface
    {
        if (!$productId) {
            return null;
        }
        try {
            return $this->productRepository->getById($productId, false, $storeId);
        } catch (NoSuchEntityException $e) {
            return null;
        }
    }

    /**
     * Full URL of the product's base image, empty when the product has no image
     *
     * @param ProductInterface $product
     * @param int $storeId
     * @return string
     */
    private function getImageUrl(ProductInterface $product, int $storeId): string
    {
        $image = (string)$product->getData('image');
        if ($image === '' || $image === 'no_selection') {
            return '';
        }
        try {
            $mediaUrl = $this->storeManager->getStore($storeId)->getBaseUrl(UrlInterface::URL_TYPE_MEDIA);
        } catch (NoSuchEntityException $e) {
            return '';
        }

        return $mediaUrl . 'catalog/product/' . ltrim($image, '/');
    }
}
