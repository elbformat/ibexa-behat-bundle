<?php

declare(strict_types=1);

namespace Elbformat\IbexaBehatBundle\Context;

use Behat\Hook\BeforeScenario;
use Behat\Step\Given;
use Behat\Step\Then;
use Doctrine\ORM\EntityManagerInterface;
use Elbformat\IbexaBehatBundle\State\State;
use Elbformat\SymfonyBehatBundle\Context\AbstractDatabaseContext;
use Elbformat\SymfonyBehatBundle\Helper\PropertyTypeExtractor;
use Ibexa\Contracts\Core\Ibexa;
use Ibexa\Contracts\Core\Repository\Exceptions\NotFoundException;
use Ibexa\Contracts\Core\Repository\Repository;
use Ibexa\Contracts\Core\Repository\Values\Content\TrashItem;
use Webmozart\Assert\Assert;

/**
 * Basic creating and testing contents and locations.
 *
 * @author Hannes Giesenow <hannes.giesenow@format-h.com>
 *
 * @extends AbstractDatabaseContext<TrashItem>
 */
class TrashContext extends AbstractDatabaseContext
{
    public function __construct(
        protected Repository $repo,
        EntityManagerInterface $em,
        PropertyTypeExtractor $propertyTypeExtractor,
        protected State $state,
        protected int $minId,
    ) {
        parent::__construct($em, $propertyTypeExtractor);
    }

    #[BeforeScenario]
    public function resetDb(): void
    {
        // Content
        if (version_compare(Ibexa::VERSION, '5.0.0', '<')) {
            $this->exec('DELETE FROM `ezcontentobject_trash` WHERE contentobject_id >= '.$this->minId);
        } else {
            $this->exec('DELETE FROM `ibexa_content_trash` WHERE contentobject_id >= '.$this->minId);
        }
    }

    #[Given('the content object is trashed')]
    #[Given('the content object :id is trashed')]
    public function theContentObjectIsTrashed(?int $id = null): void
    {
        $this->repo->sudo(function (Repository $repo) use ($id): void {
            $svc = $repo->getTrashService();
            if (null === $id) {
                $locationId = $this->state->getLastContent()->contentInfo->mainLocationId;
            } else {
                $locationId = $repo->getContentService()->loadContentInfo($id)->mainLocationId;
            }
            Assert::notNull($locationId);
            $location = $repo->getLocationService()->loadLocation($locationId);
            $svc->trash($location);
        });
    }

    #[Then('there exists no content object with id :id in trash')]
    public function thereExistsNoContentObjectWithIdInTrash(int $id): void
    {
        $this->repo->sudo(static function (Repository $repo) use ($id): void {
            $svc = $repo->getTrashService();
            try {
                $svc->loadTrashItem($id);
            } catch (NotFoundException $e) {
                return;
            }
            throw new \DomainException('Content found');
        });
    }

    #[Then('there exists a content object with id :id in trash')]
    public function thereExistsAContentObjectWithIdInTrash(int $id): void
    {
        $this->repo->sudo(static function (Repository $repo) use ($id): void {
            $svc = $repo->getTrashService();
            $svc->loadTrashItem($id);
        });
    }

    protected function getClassName(): string
    {
        return TrashItem::class;
    }
}
