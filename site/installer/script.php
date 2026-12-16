<?php
/**
 * Prepare the bundled Solidres sample properties during Playground snapshot creation.
 * SPDX-License-Identifier: GPL-3.0-or-later
 */

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Factory\MVCFactory;
use Joomla\Component\Solidres\Administrator\Model\SystemModel;
use Joomla\Database\DatabaseInterface;

final class Files_StayLabInstallerScript
{
    public function install(): bool
    {
        $db = Factory::getContainer()->get(DatabaseInterface::class);
        if (!Factory::getApplication()->isClient('cli')
            || (int) $db->setQuery('SELECT COUNT(*) FROM #__users')->loadResult() !== 1) {
            throw new RuntimeException('Stay Lab requires a fresh single-user Playground build.');
        }

        // The new component may not be in Joomla's namespace cache until the next request.
        $root = JPATH_ADMINISTRATOR . '/components/com_solidres';
        require_once $root . '/src/Model/SystemModel.php';
        $model = new SystemModel(['ignore_request' => true], new MVCFactory('Joomla\\Component\\Solidres'));
        $model->setDatabase($db);
        if (!$model->canInstallSampleData()) {
            throw new RuntimeException('Stay Lab requires an empty Solidres property list.');
        }

        // Solidres selects only the installed sections and generates dates relative to import.
        if (!$model->installSampleData()) {
            throw new RuntimeException('Solidres sample import failed: ' . $model->getError());
        }

        // Keep menu IDs in sync with the three example properties after an upgrade.
        $aliases = $db->setQuery(
            'SELECT alias FROM #__sr_reservation_assets WHERE id IN (1, 3, 5) AND state = 1 ORDER BY id'
        )->loadColumn();
        if ($aliases !== ['sunflower-beach-resort', 'chestnut-boutique-hotel', 'aurora-lodge']) {
            throw new RuntimeException('Check the property IDs in the Stay Lab menu configuration.');
        }

        return true;
    }
}
