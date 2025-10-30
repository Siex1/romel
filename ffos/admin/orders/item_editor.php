<?php require_once('../config.php'); ?>
<style>
    .editor-header{background:#e07b39;color:#fff;padding:1rem;border-radius:.25rem;margin-bottom:1rem}
    .order-card{border:1px solid #f2d0b9;border-radius:12px;box-shadow:0 4px 14px rgba(0,0,0,.06);overflow:hidden}
    .order-card .card-header{background:linear-gradient(90deg,#e07b39,#f08f52);color:#fff;font-weight:700}
    .order-list{max-height:24em;overflow:auto;position:relative}
    .order-list-header{position:sticky;top:0;z-index:2 !important;background-color:#e07b39;color:#fff;font-weight:bold;border-bottom:1px solid #c66c2f}
    .order-body{position:relative;z-index:1 !important}
    .order-body div:hover{background-color:rgba(224,123,57,.2)}
    .btn-edit{border:1px solid #ccc}
    @media (max-width: 768px){ .order-row{flex-direction:column;align-items:flex-start;gap:.35rem} }
    /* Notes copy from kitchen */
    .order-notes{background:#fffaf5;color:#7a4b1f;border-left:4px solid #e07b39;padding:.5rem .75rem;margin:.5rem .75rem;border-radius:6px;font-size:.9rem;display:block;word-break:break-word;white-space:pre-wrap}
    .order-notes b{color:#c66c2f}
    .order-notes .order-notes-toggle{background:none;border:none;color:#e07b39;font-weight:700;cursor:pointer;margin-left:.35rem}
    .order-notes .order-notes-toggle:hover{color:#c66c2f;text-decoration:underline}
    /* POS-style modifier buttons */
    .modifier-group{margin-bottom:1em}
    .modifier-group label{font-weight:600;margin-bottom:.5em;color:#333}
    .modifier-options{display:flex;flex-wrap:wrap;gap:.5em}
    .modifier-option{padding:.5em 1em;border:2px solid #e07b39;border-radius:999px;background:#fff;color:#e07b39;cursor:pointer;transition:all .2s;font-size:.9em}
    .modifier-option:hover{background:#ffe5d6}
    .modifier-option.active{background:#e07b39;color:#fff}
</style>

<div class="editor-header">
    <h3 class="m-0">Order List (Cashier Side)</h3>
  </div>

<div class="row" id="orders-wrap"></div>

<noscript id="order-card">
<div class="col-lg-6 col-md-12 mb-3">
  <div class="card order-card">
    <div class="card-header"><div class="card-title m-0">Queue #<span class="qnum"></span></div></div>
    <div class="order-notes" style="display:none"><b>Notes:</b> <span class="order-notes-text"></span><button class="order-notes-toggle" type="button" style="display:none">See more</button></div>
    <div class="card-body p-0">
      <div class="order-list">
        <div class="d-flex w-100 order-list-header">
          <div class="col-9 m-0 border"><b>Product</b></div>
          <div class="col-3 m-0 border text-center">QTY</div>
        </div>
        <div class="order-body"></div>
      </div>
    </div>
  </div>
</div>
</noscript>

<noscript id="order-row">
  <div class="d-flex w-100">
    <div class="col-9 m-0 border item-name"></div>
    <div class="col-3 m-0 border text-center item-qty"></div>
  </div>
</noscript>

<script>
function fetchOrders(){
    let listed = [];
    $('#orders-wrap .order-card[data-id]').each(function(){ listed.push($(this).attr('data-id')); });
    $.ajax({
        url:_base_url_+"classes/Master.php?f=get_order",
        method:'POST', data:{ listed: listed }, dataType:'json',
        success: function(resp){
            if(resp.status !== 'success') return;
            (resp.data||[]).forEach(o=>{
                const card = $($('#order-card').html());
                card.find('.qnum').text(o.queue);
                card.find('.order-card').attr('data-id', o.id);
                // notes like kitchen
                var notes = (o.customer_notes||'').trim();
                var textEl = card.find('.order-notes-text');
                var toggleEl = card.find('.order-notes-toggle');
                if(notes.length){
                    var limit = 140;
                    card.find('.order-notes').show();
                    if(notes.length > limit){
                        var shortTxt = notes.slice(0, limit).trim() + '…';
                        textEl.text(shortTxt);
                        textEl.attr('data-short', shortTxt);
                        textEl.attr('data-full', notes);
                        toggleEl.text('See more').show();
                        toggleEl.off('click').on('click', function(){
                            var expanded = $(this).attr('data-expanded') === '1';
                            if(expanded){
                                textEl.text(textEl.attr('data-short'));
                                $(this).text('See more').attr('data-expanded','0');
                            } else {
                                textEl.text(textEl.attr('data-full'));
                                $(this).text('See less').attr('data-expanded','1');
                            }
                        });
                    } else {
                        textEl.text(notes);
                        toggleEl.hide();
                    }
                }
                (o.item_arr||[]).forEach(it=>{
                    let label = it.item;
                    const modsOld = it.modifiers ? it.modifiers : '';
                    if(modsOld){
                        try{ const m = JSON.parse(modsOld||'{}');
                            const parts=[];
                            if(m.size && m.size!=='regular') parts.push(m.size_label || m.size);
                            if(m.temp) parts.push(m.temp);
                            if(m.sugar && m.sugar!=='normal') parts.push(m.sugar+" sugar");
                            if(m.ice && m.ice!=='normal') parts.push(m.ice+" ice");
                            if(m.with_rice === 'yes') parts.push('with rice');
                            if(Array.isArray(m.flavors) && m.flavors.length) parts.push('flavors: '+m.flavors.join('/'));
                            if(parts.length) label += " ("+parts.join(', ')+")";
                        }catch(e){}
                    }
                    const row = $($('#order-row').html());
                    // mimic kitchen: clone header row structure without the header class
                    const nameCol = row.find('.item-name');
                    nameCol.html('<div>'+label+'</div><div class="mt-1">\
                        <button class="btn btn-xs btn-default btn-edit-item" style="border:1px solid #ccc" type="button">Edit</button>\
                        <button class="btn btn-xs btn-default btn-del-item" style="border:1px solid #e07b39;color:#e07b39" type="button">Delete</button>\
                    </div>');
                    row.find('.item-qty').text(parseInt(it.quantity).toLocaleString());
                    card.find('.order-body').append(row);
                    // wire actions consistent with kitchen
                    nameCol.find('.btn-del-item').click(function(){
                        _conf("Delete this item?", 'delete_order_item', [o.id, it.menu_id, modsOld]);
                    });
                    nameCol.find('.btn-edit-item').click(function(){
                        openEditModal({
                            orderId: o.id,
                            menuId: it.menu_id,
                            productLabel: label,
                            quantity: parseInt(it.quantity)||1,
                            modifiersJson: modsOld
                        });
                    });
                });
                $('#orders-wrap').append(card);
            });
        }
    });
}

$(function(){
    $('body').addClass('sidebar-collapse');
    fetchOrders();
    setInterval(fetchOrders, 700);
});
</script>

<!-- Reuse the same modal behavior if on kitchen page is loaded globally; if not, inline minimal modal -->
<script>
if(!$('#editItemModal').length){
document.write(`
<div class="modal fade" id="editItemModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Item</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="form-group mb-2"><label>Item</label><div id="ei-item-label" class="form-control" style="background:#f8f9fa"></div></div>
        <div class="form-group mb-2"><label>Quantity</label><input type="number" min="1" id="ei-qty" class="form-control" /></div>
        <div class="modifier-group">
            <label>Size</label>
            <div class="modifier-options" id="ei-sizeOptions">
                <div class="modifier-option" data-mod="size" data-val="regular">Regular</div>
                <div class="modifier-option" data-mod="size" data-val="large">Large</div>
                <div class="modifier-option" data-mod="size" data-val="xlarge">X-Large</div>
            </div>
        </div>
        <div class="modifier-group">
            <label>Sugar Level</label>
            <div class="modifier-options" id="ei-sugarOptions">
                <div class="modifier-option" data-mod="sugar" data-val="normal">Normal</div>
                <div class="modifier-option" data-mod="sugar" data-val="less">Less Sugar</div>
                <div class="modifier-option" data-mod="sugar" data-val="extra">Extra Sugar</div>
                <div class="modifier-option" data-mod="sugar" data-val="none">No Sugar</div>
            </div>
        </div>
        <div class="modifier-group">
            <label>Temperature</label>
            <div class="modifier-options" id="ei-tempOptions">
                <div class="modifier-option" data-mod="temp" data-val="cold">Cold</div>
                <div class="modifier-option" data-mod="temp" data-val="hot">Hot</div>
            </div>
        </div>
        <div class="modifier-group">
            <label>Ice <small class="text-muted ei-ice-hint"></small></label>
            <div class="modifier-options" id="ei-iceOptions">
                <div class="modifier-option" data-mod="ice" data-val="normal">Normal</div>
                <div class="modifier-option" data-mod="ice" data-val="less">Less Ice</div>
                <div class="modifier-option" data-mod="ice" data-val="extra">Extra Ice</div>
                <div class="modifier-option" data-mod="ice" data-val="none">No Ice</div>
            </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <button type="button" id="ei-save" class="btn btn-primary" style="background:#e07b39;border-color:#e07b39">Save</button>
      </div>
    </div>
  </div>
</div>
`);
let EI_CTX = { orderId: 0, menuId: 0, modifiersOld: '', prevIce: 'normal' };
window.openEditModal = function(opts){
    EI_CTX.orderId = opts.orderId;
    EI_CTX.menuId = opts.menuId;
    EI_CTX.modifiersOld = opts.modifiersJson || '';
    $('#ei-item-label').text(opts.productLabel);
    $('#ei-qty').val(opts.quantity);
    let mods = {}; try{ mods = opts.modifiersJson ? JSON.parse(opts.modifiersJson) : {}; }catch(e){}
    // Reset active states
    $('.modifier-option').removeClass('active');
    $('#ei-sizeOptions .modifier-option[data-val="'+(mods.size||'regular')+'"]').addClass('active');
    $('#ei-sugarOptions .modifier-option[data-val="'+(mods.sugar||'normal')+'"]').addClass('active');
    $('#ei-tempOptions .modifier-option[data-val="'+(mods.temp||'cold')+'"]').addClass('active');
    const iceVal = (mods.ice||'normal');
    $('#ei-iceOptions .modifier-option[data-val="'+iceVal+'"]').addClass('active');
    EI_CTX.prevIce = iceVal;
    applyTempRules_Edit();
    $('#editItemModal').modal('show');
}
// POS-like button interactions
$(document).on('click', '#editItemModal .modifier-option', function(){
    const mod = $(this).data('mod');
    $(this).siblings('[data-mod="'+mod+'"]').removeClass('active');
    $(this).addClass('active');
    if(mod === 'temp') applyTempRules_Edit();
    if(mod === 'ice') EI_CTX.prevIce = $(this).data('val');
});
// Enforce HOT -> only No Ice, revert to previous on COLD
function applyTempRules_Edit(){
    const temp = $('#ei-tempOptions .modifier-option.active').data('val');
    const allIce = $('#ei-iceOptions .modifier-option');
    const noIce = $('#ei-iceOptions .modifier-option[data-val="none"]');
    if(temp === 'hot'){
        // remember current ice before forcing none
        const currentIce = $('#ei-iceOptions .modifier-option.active').data('val');
        if(currentIce) EI_CTX.prevIce = currentIce;
        allIce.hide().removeClass('active');
        noIce.show().addClass('active');
        $('.ei-ice-hint').text('Ice disabled for HOT drinks').addClass('text-danger');
    } else {
        allIce.show().removeClass('active');
        const restore = EI_CTX.prevIce && EI_CTX.prevIce !== 'none' ? EI_CTX.prevIce : 'normal';
        $('#ei-iceOptions .modifier-option[data-val="'+restore+'"]').addClass('active');
        $('.ei-ice-hint').text('');
    }
}
$('#ei-save').off('click').on('click', function(){
    const qty = Math.max(1, parseInt($('#ei-qty').val()||'1'));
    const mods = {
        size: $('#ei-sizeOptions .modifier-option.active').data('val') || 'regular',
        sugar: $('#ei-sugarOptions .modifier-option.active').data('val') || 'normal',
        temp: $('#ei-tempOptions .modifier-option.active').data('val') || 'cold',
        ice: $('#ei-iceOptions .modifier-option.active').data('val') || 'normal'
    };
    if(mods.temp === 'hot') mods.ice = 'none';
    start_loader();
    $.ajax({ url:_base_url_+"classes/Master.php?f=update_order_item_all", method:"POST",
        data:{ order_id: EI_CTX.orderId, menu_id: EI_CTX.menuId, modifiers_old: EI_CTX.modifiersOld, modifiers_new: JSON.stringify(mods), quantity: qty }, dataType:"json",
        success: function(resp){ if(typeof resp=='object' && resp.status=='success'){ $('#editItemModal').modal('hide'); alert_toast('Item updated.','success'); fetchOrders(); } else { alert_toast('An error occurred','error'); } end_loader(); },
        error: err => { console.log(err); alert_toast('An error occurred','error'); end_loader(); }
    });
});
}
</script>


