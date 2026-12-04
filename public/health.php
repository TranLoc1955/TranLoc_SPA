<?php
/**
 * Health check endpoint cho Render / Load Balancer.
 * Trả về HTTP 200 để xác nhận Apache + PHP hoạt động mà không phụ thuộc CSDL.
 */
http_response_code(200);
header('Content-Type: application/json; charset=utf-8');
echo json_encode(['status' => 'ok']);
