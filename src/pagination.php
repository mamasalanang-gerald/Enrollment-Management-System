<?php
// Pagination helper functions

define('ITEMS_PER_PAGE', 10);

function getPaginationParams() {
    $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
    $limit = ITEMS_PER_PAGE;
    $offset = ($page - 1) * $limit;
    return ['page' => $page, 'limit' => $limit, 'offset' => $offset];
}

function getTotalPages($totalItems) {
    return max(1, ceil($totalItems / ITEMS_PER_PAGE));
}

function renderPagination($currentPage, $totalPages, $baseUrl = '') {
    if ($totalPages <= 1) return '';
    
    // Preserve existing query params
    $queryParams = $_GET;
    unset($queryParams['page']);
    $queryString = http_build_query($queryParams);
    $separator = $queryString ? '&' : '';
    $base = $baseUrl ?: strtok($_SERVER['REQUEST_URI'], '?');
    $base .= $queryString ? '?' . $queryString : '?';
    
    $html = '<div class="pagination">';
    
    // Previous button
    if ($currentPage > 1) {
        $html .= '<a href="' . $base . $separator . 'page=' . ($currentPage - 1) . '" class="page-btn">← Prev</a>';
    } else {
        $html .= '<span class="page-btn disabled">← Prev</span>';
    }
    
    // Page numbers
    $html .= '<div class="page-numbers">';
    
    $start = max(1, $currentPage - 2);
    $end = min($totalPages, $currentPage + 2);
    
    if ($start > 1) {
        $html .= '<a href="' . $base . $separator . 'page=1" class="page-num">1</a>';
        if ($start > 2) $html .= '<span class="page-dots">...</span>';
    }
    
    for ($i = $start; $i <= $end; $i++) {
        if ($i == $currentPage) {
            $html .= '<span class="page-num active">' . $i . '</span>';
        } else {
            $html .= '<a href="' . $base . $separator . 'page=' . $i . '" class="page-num">' . $i . '</a>';
        }
    }
    
    if ($end < $totalPages) {
        if ($end < $totalPages - 1) $html .= '<span class="page-dots">...</span>';
        $html .= '<a href="' . $base . $separator . 'page=' . $totalPages . '" class="page-num">' . $totalPages . '</a>';
    }
    
    $html .= '</div>';
    
    // Next button
    if ($currentPage < $totalPages) {
        $html .= '<a href="' . $base . $separator . 'page=' . ($currentPage + 1) . '" class="page-btn">Next →</a>';
    } else {
        $html .= '<span class="page-btn disabled">Next →</span>';
    }
    
    $html .= '</div>';
    
    return $html;
}
