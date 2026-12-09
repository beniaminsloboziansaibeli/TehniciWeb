<?php
/**
 * Admin Actions Handler (Confirm, Cancel, Delete, Export)
 */

require_once __DIR__ . '/../helpers/admin-auth.php';
require_once __DIR__ . '/../helpers/csrf.php';
require_once __DIR__ . '/../helpers/reservations-handler.php';
require_once __DIR__ . '/../helpers/ajax.php';

require_auth();

$error = '';
$success = '';
$isAjaxRequest = is_ajax_request();

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    if (!validate_csrf_token()) {
        if ($isAjaxRequest) {
            json_response([
                'success' => false,
                'message' => 'Security token invalid.',
            ], 422);
        }

        $error = 'Security token invalid.';
    } else {
        $action = trim($_POST['action'] ?? '');
        $id = trim($_POST['id'] ?? '');
        
        if ($action === 'confirm' && !empty($id)) {
            if (update_reservation($id, ['status' => 'confirmed'])) {
                if ($isAjaxRequest) {
                    json_response([
                        'success' => true,
                        'message' => 'Reservation confirmed successfully.',
                        'reservationId' => $id,
                        'status' => 'confirmed',
                        'action' => 'confirm',
                    ]);
                }

                header('Location: /admin/?success=confirmed', true, 302);
                exit;
            } else {
                if ($isAjaxRequest) {
                    json_response([
                        'success' => false,
                        'message' => 'Unable to confirm reservation.',
                    ], 422);
                }

                header('Location: /admin/?error=update_failed', true, 302);
                exit;
            }
        } elseif ($action === 'cancel' && !empty($id)) {
            if (update_reservation($id, ['status' => 'cancelled'])) {
                if ($isAjaxRequest) {
                    json_response([
                        'success' => true,
                        'message' => 'Reservation cancelled successfully.',
                        'reservationId' => $id,
                        'status' => 'cancelled',
                        'action' => 'cancel',
                    ]);
                }

                header('Location: /admin/?success=cancelled', true, 302);
                exit;
            } else {
                if ($isAjaxRequest) {
                    json_response([
                        'success' => false,
                        'message' => 'Unable to cancel reservation.',
                    ], 422);
                }

                header('Location: /admin/?error=update_failed', true, 302);
                exit;
            }
        } elseif ($action === 'delete' && !empty($id)) {
            if (delete_reservation($id)) {
                if ($isAjaxRequest) {
                    json_response([
                        'success' => true,
                        'message' => 'Reservation deleted successfully.',
                        'reservationId' => $id,
                        'action' => 'delete',
                    ]);
                }

                header('Location: /admin/?success=deleted', true, 302);
                exit;
            } else {
                if ($isAjaxRequest) {
                    json_response([
                        'success' => false,
                        'message' => 'Unable to delete reservation.',
                    ], 422);
                }

                header('Location: /admin/?error=delete_failed', true, 302);
                exit;
            }
        } elseif ($action === 'export') {
            // Build filter array
            $filters = [];
            
            if (!empty($_POST['status_filter']) && $_POST['status_filter'] !== 'all') {
                $filters['status'] = $_POST['status_filter'];
            }
            
            if (!empty($_POST['date_filter']) && $_POST['date_filter'] !== 'all') {
                $filters['date_filter'] = $_POST['date_filter'];
            }
            
            if (!empty($_POST['search_query'])) {
                $filters['search'] = $_POST['search_query'];
            }
            
            $reservations = get_filtered_reservations($filters);
            sort_reservations($reservations, 'created_at', 'desc');
            
            $csv = export_to_csv($reservations);
            
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="reservations_' . date('Y-m-d_His') . '.csv"');
            header('Content-Length: ' . strlen($csv));
            header('Pragma: no-cache');
            header('Expires: 0');
            echo $csv;
            exit;
        }

        if ($isAjaxRequest) {
            json_response([
                'success' => false,
                'message' => 'Invalid action.',
            ], 422);
        }
    }
}

header('Location: /admin/');
exit;
