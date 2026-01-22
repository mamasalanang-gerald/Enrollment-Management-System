<?php
/**
 * Helper functions for sorting table data
 */

/**
 * Generate a sort link for table headers
 * 
 * @param string $display_name Display name for the column
 * @param string $column Column identifier for sorting
 * @param string $current_sort Currently sorted column
 * @param string $current_order Current sort order
 * @param string $q Current search query
 * @param string $page Current page name (without .php)
 * @return string HTML th element with sort link
 */
function sortLink($display_name, $column, $current_sort, $current_order, $q, $page) {
    $new_order = ($current_sort == $column && $current_order == 'asc') ? 'desc' : 'asc';
    $is_sorted = ($current_sort == $column);
    $arrow = $is_sorted ? '<span class="sort-arrow">' . ($current_order == 'asc' ? '↑' : '↓') . '</span>' : '';
    
    return sprintf(
        '<th class="%s"><a href="%s.php?action=list&sort=%s&order=%s&q=%s">%s%s</a></th>',
        $is_sorted ? 'sort-' . $current_order : '',
        h($page),
        urlencode($column),
        urlencode($new_order),
        urlencode($q),
        h($display_name),
        $arrow
    );
}

/**
 * Validate and get sort parameters
 * 
 * @param string $default_sort Default sort column
 * @param array $allowed_sorts Array of allowed sort columns
 * @param array $params Request parameters ($_GET typically)
 * @return array Array with 'sort' and 'order' keys
 */
function getSortParams($default_sort, $allowed_sorts, $params) {
    $sort = $params['sort'] ?? $default_sort;
    $order = $params['order'] ?? 'desc';
    
    // Validate sort column
    if (!in_array($sort, $allowed_sorts)) {
        $sort = $default_sort;
    }
    
    // Validate order
    $allowed_orders = ['asc', 'desc'];
    if (!in_array($order, $allowed_orders)) {
        $order = 'desc';
    }
    
    return ['sort' => $sort, 'order' => $order];
}

/**
 * Get sort field for SQL query, handling table aliases
 * 
 * @param string $sort Sort column
 * @param array $alias_map Map of column prefixes to table aliases
 * @return string Sort field for SQL query
 */
function getSortField($sort, $alias_map) {
    foreach ($alias_map as $prefix => $alias) {
        if (strpos($sort, $prefix) === 0) {
            return $alias . '.' . $sort;
        }
    }
    return $sort;
}