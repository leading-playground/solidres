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

        // Use Solidres's gallery and the ordinary Cassiopeia menu on the public site.
        $db->setQuery("UPDATE #__extensions SET enabled = 1 WHERE type = 'plugin' AND folder = 'solidres' AND element = 'simple_gallery'")->execute();
        $db->setQuery("UPDATE #__modules SET position = 'menu', showtitle = 0 WHERE client_id = 0 AND module = 'mod_menu' AND position = 'sidebar-right'")->execute();
        $db->setQuery("UPDATE #__modules SET published = 0 WHERE client_id = 0 AND ((module = 'mod_login' AND position = 'sidebar-right') OR module = 'mod_breadcrumbs')")->execute();

        $this->addPhotos($db, '#__sr_reservation_assets', 'p', 'id IN (1, 3, 5)');
        $this->addPhotos($db, '#__sr_room_types', 'r', 'reservation_asset_id IN (1, 3, 5)');

        $css = JPATH_ROOT . '/media/templates/site/cassiopeia/css/user.css';
        if (is_file($css) || !copy(__DIR__ . '/user.css', $css)) {
            throw new RuntimeException('Stay Lab requires a fresh Cassiopeia template with no user.css.');
        }

        return true;
    }

    private function addPhotos(DatabaseInterface $db, string $table, string $type, string $filter): void
    {
        $records = $db->setQuery("SELECT id, alias FROM $table WHERE $filter")->loadObjectList();
        foreach ($records as $record) {
            $alias = $record->alias;
            if (!preg_match('/^[a-z0-9-]+$/D', $alias) || !is_file(__DIR__ . "/photos/$alias.webp")) {
                throw new RuntimeException('Check the Stay Lab photo for ' . $alias);
            }

            $folder = JPATH_ROOT . "/images/bookingengine/$type/" . (int) $record->id;
            if (!is_dir("$folder/thumbs") && !mkdir("$folder/thumbs", 0755, true)) {
                throw new RuntimeException('Cannot prepare the sample gallery for ' . $alias);
            }

            // Use one optimized WebP at Solidres's standard display paths, without requiring GD.
            $paths = ['stay.webp', 'thumbs/stay_75x75.webp', 'thumbs/stay_300x250.webp',
                'thumbs/stay_310x250.webp', 'thumbs/stay_875x350.webp'];
            foreach ($paths as $path) {
                if (!copy(__DIR__ . "/photos/$alias.webp", "$folder/$path")) {
                    throw new RuntimeException('Could not copy the sample photo for ' . $alias);
                }
            }
            $row = (object) ['id' => (int) $record->id, 'images' => '["stay.webp"]'];
            $db->updateObject($table, $row, 'id');
        }
    }
}
