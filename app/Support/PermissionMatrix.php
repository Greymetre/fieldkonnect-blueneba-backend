<?php

namespace App\Support;

/**
 * Turns the flat permissions table into a Module × Action matrix for the
 * Roles & Permissions screen.
 *
 *   lead_access, lead_create, lead_edit ...  → module "Lead", columns View / Create / Edit
 *   lead_assign (no known suffix)            → module "Lead", "Other" chip "Assign"
 *
 * The same name can exist under several guards (users / web / App\Models\User);
 * all ids of a name share one checkbox so a tick covers every copy.
 */
class PermissionMatrix
{
    public const COLUMNS = [
        'view'     => 'View',
        'create'   => 'Create',
        'edit'     => 'Edit',
        'show'     => 'Show',
        'delete'   => 'Delete',
        'active'   => 'Active',
        'upload'   => 'Upload',
        'download' => 'Download',
        'template' => 'Template',
    ];

    /** Name suffix → column. */
    private const SUFFIXES = [
        'access' => 'view', 'view' => 'view', 'list' => 'view',
        'create' => 'create', 'add' => 'create',
        'edit' => 'edit', 'update' => 'edit',
        'show' => 'show',
        'delete' => 'delete', 'destroy' => 'delete',
        'active' => 'active',
        'upload' => 'upload', 'import' => 'upload',
        'download' => 'download', 'export' => 'download',
        'template' => 'template',
    ];

    /**
     * @param array<string, int[]> $idsByName permission name → ids
     * @return array<int, array{key:string,label:string,cells:array,others:array}>
     */
    public static function build(array $idsByName): array
    {
        $modules = [];
        $loose = [];

        // Pass 1: names with a known action suffix define the modules.
        foreach ($idsByName as $name => $ids) {
            [$prefix, $col] = self::splitSuffix($name);
            if ($prefix === null) {
                $loose[$name] = $ids;
                continue;
            }
            $modules[$prefix] ??= self::module($prefix);
            if (!isset($modules[$prefix]['cells'][$col])) {
                $modules[$prefix]['cells'][$col] = ['ids' => $ids, 'names' => [$name]];
            } else {
                // e.g. both lead_access and lead_view: keep them on one checkbox
                $modules[$prefix]['cells'][$col]['ids'] = array_values(array_unique(array_merge($modules[$prefix]['cells'][$col]['ids'], $ids)));
                $modules[$prefix]['cells'][$col]['names'][] = $name;
            }
        }

        // Pass 2: other names join the module with the longest matching prefix.
        $prefixes = array_keys($modules);
        usort($prefixes, fn ($a, $b) => strlen($b) - strlen($a));
        foreach ($loose as $name => $ids) {
            $home = null;
            foreach ($prefixes as $p) {
                if (str_starts_with($name, $p . '_')) {
                    $home = $p;
                    break;
                }
            }
            if ($home === null) {
                $modules[$name] ??= self::module($name);
                $modules[$name]['others'][] = ['label' => self::humanize($name), 'ids' => $ids, 'names' => [$name]];
            } else {
                $modules[$home]['others'][] = ['label' => self::humanize(substr($name, strlen($home) + 1)), 'ids' => $ids, 'names' => [$name]];
            }
        }

        $out = array_values($modules);
        usort($out, fn ($a, $b) => strnatcasecmp($a['label'], $b['label']));

        return $out;
    }

    public static function humanize(string $name): string
    {
        return ucwords(trim(preg_replace('/[_\-\s]+/', ' ', $name)));
    }

    private static function module(string $key): array
    {
        return ['key' => $key, 'label' => self::humanize($key), 'cells' => [], 'others' => []];
    }

    /** @return array{0:?string,1:?string} [prefix, column] */
    private static function splitSuffix(string $name): array
    {
        if (preg_match('/^(.+)_(' . implode('|', array_keys(self::SUFFIXES)) . ')$/', $name, $m)) {
            return [$m[1], self::SUFFIXES[$m[2]]];
        }
        return [null, null];
    }
}
