</main><?php if(current_user()):?><footer class="app-footer"><span>Encuesta. · Gestión territorial</span><span>Sistema de gestión de solicitudes</span></footer></div><?php endif;?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php if(!empty($includeMap)):?><script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script><script src="assets/js/map.js?v=4"></script><?php endif;?><script src="assets/js/ui.js?v=4" defer></script></body></html>
