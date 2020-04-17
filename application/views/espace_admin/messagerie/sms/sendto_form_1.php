<div id="new_timetable_form" style="padding: 0; border: 0; box-shadow: none; margin: 0; min-height: 500px;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-envelope"></i> 
            </span><?php echo $this->lang->line('MESSAGERIE'); ?> / <?php echo $this->lang->line("contacts"); ?>
        </h3>
        <div class="vd_panel-menu">
            <div  onclick="closepopupform()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
        </div>
    </div>

    <form id="frm_record_profAbs" role="form" action="#" class="form-horizontal">

        <div class="row">
            <div class="col-md-4">
                <label class="control-label"><?php echo $this->lang->line("sourcecontact"); ?></label>
                <div class="controls">
                    <select onchange="displays_para(this)" id="sms_sendto_contact_source" name="sms_sendto_contact_source" placeholder="<?php echo $this->lang->line('source'); ?>" class="width-100 validate[required]">
                        <option></option>
                        <option value="adherent"><?php echo $this->lang->line("adherent"); ?></option>
                        <option value="personnel"><?php echo $this->lang->line("personnel"); ?></option>
                        <option value="rappelcotisation"><?php echo $this->lang->line("rappelcotisation"); ?></option>
                        <option value="rappelrembousement"><?php echo $this->lang->line("rappelrembousement"); ?></option>
                    </select>
                </div>
            </div>
        </div>
        <hr/>
        
        <div class="row hide" id="row_search_result">
            <div class="col-sm-12">
                <table id="sms_sendto_list_contact" data-current-target="" class="table table-hover" >
                    <thead>
                    <th class="ac" style="max-width:30px;">#</th>
                    <th><?php echo $this->lang->line('nompren'); ?></th>
                    <th><?php echo $this->lang->line('tel'); ?></th>
                    <th class="ac"><input type="checkbox"  /></th>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
        <div class="row" id="row_adherent_search_para">
            
        </div>
        <div class="row" id="row_rappel_rembousement_search_para">
            
        </div>
        <div class="row" id="row_rappel_operation_search_para">
            
        </div>
        <div class="row" id="row_adherent_search_para">
            
        </div>
    </form>
</div>

<script type="text/javascript">
    jQuery(document).ready(function ($) {
        $("#sms_sendto_contact_source, #sms_sendto_classe, #sms_sendto_annee").select2({allowClear: true});
        var oTable = $("#sms_sendto_list_contact").dataTable({
            "language": {
                "url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php echo $this->session->userdata('language'); ?>.js"},
            "iDisplayLength": 7,
            "aLengthMenu": [7, 10, 25, 50, 100]
        });

    });

    function sms_sendto_get_contact_list(me) {
        if (!$("#sms_sendto_contact_source").val()) {
            return false;
        }

        try {
            wait();
            var oTable = $("#sms_sendto_list_contact").dataTable();
            oTable.fnClearTable();
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>messagerie/sms_sendto_get_contact_list",
                data: {
                    source: $("#sms_sendto_contact_source").val(),
                    classe: $("#sms_sendto_classe").val(),
                    annee: $("#sms_sendto_annee").val(),
                },
                success: function (data) {
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        var n = result.records.length, i = 0;

                        for (i = 0; i < n; i++) {
                            var a = oTable.fnAddData([
                                '<td><div class="ac width-100"> ' + (i + 1) + '</div></td>',
                                '<td>' + result.records[i].nompren + '</td>',
                                '<td>' + result.records[i].tel + '</td>',
                                '<td><div class="ac width-100"><input type="checkbox" value="' + result.records[i].tel + '" /></div></td>'
                            ]);
                        }
                        unwait();
                    }
                }
            });
        } catch (err) {
            unwait();
            notify("Code err : " + err, null, "error");
        }
    }

    function format_phone_no_(no) {
        var indi = "<?php echo $sms_telindicateur; ?>"
        plu = no.replace(' ', '').substr(0, 1);
        if (plu !== '+') {
            no = indi + no;
        }
        return no;
    }

    function get_selected_number() {
        var oTable = $("#sms_sendto_list_contact").DataTable();
        //oTable.page.len(1000).draw();

        var list_sms = '';
        $(oTable.rows().nodes()).find(':checkbox').each(function () {
            if ($(this).is(":checked") && $(this).attr("value") !== 'undefined') {
                list_sms += format_phone_no_($(this).attr("value")) + ', ';
            }
        });

        return rtrim(list_sms, ',');

    }

    function set_send_sms_list() {
        l = get_selected_number() + ' ' + $("#sms_msg_send_to").val();
        $("#sms_msg_send_to").val(trim(l, ' '));
        closepopupform();
    }
    
    function displays_para(){}


</script>