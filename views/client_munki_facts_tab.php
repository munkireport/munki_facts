
<div id="lister" style="font-size: large; float: right;">
    <a href="/show/listing/munki_facts/munki_facts" title="List">
        <i class="btn btn-default tab-btn fa fa-list-alt"></i>
    </a>
</div>
<div id="report_btn" style="font-size: large; float: right;">
    <a href="/show/report/munki_facts/munki_facts" title="Report">
        <i class="btn btn-default tab-btn fa fa-bar-chart-o"></i>
    </a>
</div>
<h2><i class="fa fa-hashtag"></i> <span data-i18n="munki_facts.client_tab"></span></h2>
  
<div id="munki_facts-msg" data-i18n="listing.loading" class="col-lg-12 text-center"></div>
  
  <div id="munki_facts-view" class="row hide">
    <div class="col-md-7">
      <table id="munki_facts-table" class="table table-striped">
        <tr>
          <th data-i18n="munki_facts.key"></th>
          <th data-i18n="munki_facts.value"></th>
        </tr>
      </table>
    </div>
  </div>

<script>
$(document).on('appReady', function(e, lang) {

  // Get munki_facts data
  $.getJSON( appUrl + '/module/munki_facts/get_data/' + serialNumber, function( data ) {
    if( data.length === 0 ){
      $('#munki_facts-msg').text(i18n.t('munki_facts.not_found'));
      return;
    }

      // Hide
      $('#munki_facts-msg').text('');
      $('#munki_facts-view').removeClass('hide');

    $.each(data, function(i,d){

        $('#munki_facts-table tbody').append(
            $('<tr/>').append(
                $('<th/>').text(d['fact_key']),
                $('<td/>').text(d['fact_value'])
            )
        )
      })
  });
});
  
</script>
