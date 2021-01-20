$(function () {
    if ($('input#add-autocomplete').length > 0) {
        $('input#add-autocomplete').typeahead({
          displayText: function(item) {
               return item.name
          },
          afterSelect: function(item) {
                this.$element[0].value = item.name;
                $("input#field-autocomplete").val(item.id);
                window.location.replace(base_url+'admin/search/index/'+item.id);
          },
          source: function (query, process) {
            $.ajax({
                    url: base_url+'admin/search/autocomplete',
                    data: {query:query},
                    dataType: "json",
                    type: "POST",
                    success: function (data) {
                        process(data)
                    }
                })
          }   
        });
    }
});