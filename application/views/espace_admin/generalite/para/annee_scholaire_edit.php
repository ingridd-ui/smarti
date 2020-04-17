<script type="text/javascript" src="<?php echo base_url(); ?>assets/plugins/bootstrap-wysiwyg/js/wysiwyg.js"></script> 
<script type="text/javascript" src="<?php echo base_url(); ?>assets/plugins/bootstrap-wysiwyg/js/bwysiwyg.js"></script>
<link href="<?php echo base_url(); ?>assets/plugins/bootstrap-wysiwyg/css/wysiwyg.css" rel="stylesheet" type="text/css">

<style>
    #tab31, #tab32{
        height:270px;
        overflow-y: auto;
    }

    .form-actions{
        background: #E5E5E5;
        margin: -10px;
    }

</style>

<div class="row">
    <div class="col-md-12">
        <div class="panel widget">
            <div class="panel-heading vd_bg-grey">
                <h3 class="panel-title"> <span class="menu-icon"> <i class="fa fa-magic"></i> </span><?php echo $this->lang->line('anneescholaire'); ?></h3>
                <div class="vd_panel-menu">
                    <div  class="menu entypo-icon forbiden"  onclick="" > <i class="fa fa-gear"></i> </div>
                    <div onclick="" data-redirect-link="<?php echo base_url(); ?>generalite/home" data-window-type="popup" data-title="<?php echo $this->lang->line('anneescholaire'); ?>" class="menu entypo-icon forbiden"> <i class="fa fa-minus"></i> </div>
                    <div  data-redirect-link="<?php echo base_url(); ?>generalite/home" onclick="closepopupform()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
                </div>
            </div>
            <div class="panel-body-list">
                <form role="form" action="#" data-currentStep="1" id="formnewAnnee" class="form-horizontal">
                    <input type="hidden" name="id" value="<?php echo $annee->id; ?>" />
                    <div  class="form-wizard condensed">
                        <div class="tab-content no-bd pd-10">
                            <div id="t1" class="tab-pane active">
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="control-label"><?php echo $this->lang->line("libelle"); ?></label>
                                        <div class="controls">
                                            <input value="<?php echo $annee->description ?>" class="validate[required, maxSize[16]]" type="text" id="libelle" name="libelle" placeholder="<?php echo $this->lang->line("libelle"); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="control-label"><?php echo $this->lang->line("startdate"); ?></label>
                                        <div class="controls">
                                            <div class="input-group input-border"> 
                                                <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                                <input value="<?php echo $annee->datedebut ?>" class="datepicker no-bd validate[required, funcCall[fctcheckpreviousyear]]" data-previews-year-enddate="<?php echo $yearcheckstatus; ?>" id="startdate" name="dd"  type="text" placeholder="dd/mm/yyyy">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="control-label"><?php echo $this->lang->line("enddate"); ?></label>
                                        <div class="controls">
                                            <div class="input-group input-border"> 
                                                <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                                <input value="<?php echo $annee->datefin ?>" id="enddate" name="df" class="datepicker no-bd validate[required, funcCall[fctcheckanuelleperiiode]]" type="text" placeholder="dd/mm/yyyy">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div style="margin-top:10px;" class="panel panel-info">
                                    <div class="panel-heading">
                                        <h3 class="panel-title">Planification des semestres</h3>
                                    </div>
                                    <table id="listPeriode" class="table table-hover table-scrollable">
                                        <thead>
                                            <tr>
                                                <th style="width:35%"><?php echo $this->lang->line('description'); ?></th>
                                                <th style="width:20%"><?php echo $this->lang->line('startdate'); ?></th>
                                                <th style="width:20%"><?php echo $this->lang->line('enddate'); ?></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if ($periode) {
                                                foreach ($periode as $row) {
                                                    ?>
                                                    <tr id="newperiodeLine" >
                                                        <td><input type="hidden" class="periode" name="periode_id[]" value="<?php echo $row->pid ?>" /><?php echo $row->periode ?></td>
                                                        <td><input type="hidden" class="annee_periode" name="annee_periode[]" value="<?php echo $row->id ?>" />
                                                            <div class="input-group input-border"> 
                                                                <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                                                <input value="<?php echo $row->datedebut ?>" name="periode_dd[]" class="datepicker dd no-bd validate[required]" type="text" placeholder="dd/mm/yyyy">
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="input-group input-border"> 
                                                                <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                                                <input value="<?php echo $row->datefin ?>" name="periode_df[]" class="datepicker df no-bd validate[required]" type="text" placeholder="dd/mm/yyyy">
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <?php
                                                }
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>

                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!-- Panel Widget --> 
    </div>
    <!-- col-md-12 --> 
</div>
<script type="text/javascript">
    jQuery(document).ready(function ($) {
        // if(!skipreadyfunction){
        $("#budgetCateg, #annee_periode").select2();

        clear_select2error();

        $('#note').wysihtml5();

        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });
        //  }
    });
    //skipreadyfunction = true;

    function move_to(rowIndex) {
        if (rowIndex < 1) {
            rowIndex = 1;
        }

        if (rowIndex > 5) {
            rowIndex = 1;
            confSavenewrecord();
            return 0;
        }
        if (rowIndex * 1 == 5) {
            $("#btnNext").text("<?php echo $this->lang->line('finish'); ?>");
            //  $("#btnNext").attr("onclick","confSavenewrecord()");
        } else {
            $("#btnNext").text("<?php echo $this->lang->line('next'); ?>");
            // $("#btnNext").attr("onclick","move_to($('#formnewAnnee').attr('data-currentStep')+1)");
        }



        if ($("#formnewAnnee").validationEngine("validate")) {
            var curr = $("#formnewAnnee").attr("data-currentStep");
            $("#h" + curr).removeClass("active");
            $("#t" + curr).removeClass("active");

            $("#h" + rowIndex).addClass("active");
            $("#t" + rowIndex).addClass("active");

            $("#formnewAnnee").attr("data-currentStep", rowIndex);

        }
    }

    function activateamount(me) {
        var type = $("#budgetCateg option:selected").attr("data-type");
        if (type > 0) {
            $("#budgetIncome").removeAttr("disabled");
            $("#budgetExpense").attr("disabled", "disabled");
            $("#budgetIncome").val("");
            $("#budgetExpense").val("-");
        } else {

            $("#budgetExpense").removeAttr("disabled");
            $("#budgetIncome").attr("disabled", "disabled");
            $("#budgetExpense").val("");
            $("#budgetIncome").val("-");
        }
    }

    function checkIfperiodeAlreadyInsert() {
        if ($("#listPeriode tr > td:contains(" + $("#periodeDescription").val() + ")").length) {
            return "<?php echo $this->lang->line('readyinsert'); ?>";
        }
    }

    function checkIfbudgetAlreadyInsert() {
        if ($('#bud' + $("#budgetCateg").val()).length) {
            return "<?php echo $this->lang->line('readyinsert'); ?>";
        }
    }

    function addBuget() {
        var v1 = $("#budgetCateg").validationEngine("validate");
        var v2 = $("#budgetIncome").validationEngine("validate");
        var v3 = $("#budgetExpense").validationEngine("validate");

        if (v1 && v2 && v3) {
            var inc = $("#budgetIncome").val();
            if (inc !== "-") {
                inc = accounting.formatNumber($("#budgetIncome").val(), 2);
            }

            var ex = $("#budgetExpense").val();
            if (ex !== "-") {
                ex = accounting.formatNumber($("#budgetExpense").val(), 2);
            }

            $("#budgetlist").append("<tr data-categId='" + $("#budgetCateg").val() + "' id='bud" + $("#budgetCateg").val() + "'><td style='width:10%' class='ac'>" + $("#rowNoBudget").val() + "</td>\n\
                                           <td style='width:35%'>" + $.trim($("#budgetCateg option:selected").text()) + "</td>  \n\
                                           <td style='width:20%'>" + inc + "</td>  \n\
                                           <td style='width:20%'>" + ex + "</td>  \n\
                                           <td style='width:15%' class='ac'><a href='javascript:' onclick='removebudgetrow(this)' title ='<?php echo $this->lang->line('removefromlist'); ?>' class='btn btn-sm btn-warning'><i class='fa fa-times'></i></a></td>\n\
                                            </tr>");
            $("#rowNoBudget").val($("#rowNoBudget").val() * 1 + 1);
            $("#budgetCateg").select2("val", "");
            $("#budgetExpense").val("");
            $("#budgetIncome").val("");

            $("#newbudgetLine").attr("style", "display:none");
        }
    }

    function displayNewperiodeLine() {
        var n1 = $("#rowNoPeriode").val() * 1;
        var n2 = $("#nbrePeriode").val() * 1;
        if (n1 <= n2) {
            $("#newperiodeLine").attr("style", "");
        } else {
            notify("<?php echo $this->lang->line('periodeLimited'); ?>", null, "warning");
        }
    }
    function displayNewbudgetLine() {
        $("#newbudgetLine").attr("style", "");
    }


    function cancelAddPeriode() {
        $("#newperiodeLine").attr("style", "display:none");
    }

    function canceladdbudget() {
        $("#newbudgetLine").attr("style", "display:none");
    }

    function fctcheckpreviousyear() {

        if ($("#startdate").attr("data-previews-year-enddate") !== "false" || $("#startdate").attr("data-previews-year-enddate") !== "noneyearfound") {
            var d1 = $("#startdate").attr("data-previews-year-enddate");
            var a1 = d1.split("/");
            if (a1.length > 1) {
                var res = dateCompare($("#startdate").attr("data-previews-year-enddate"), $("#startdate").val(), true);
                if (res == false) {
                    return "<?php echo $this->lang->line('jserrstartdateinvalid'); ?> (" + $("#startdate").attr("data-previews-year-enddate") + ")";
                }
            }
        }
    }

    function fctcheckanuelleperiiode() {
        var res = dateCompare($("#startdate").val(), $("#enddate").val());
        if (res == false) {
            return "<?php echo $this->lang->line('periodeinvalide'); ?>";
        }
    }


    function fctcheckperiode() {
        var res = dateCompare($("#pstartdate").val(), $("#penddate").val());
        if (res == false) {
            return "<?php echo $this->lang->line('periodeinvalide'); ?>";
        }
    }


    function removebudgetrow(me) {
        $(me).parent().parent().remove();
        reordertable("budgetlist", 1);
        $("#rowNoBudget").val($("#rowNoBudget").val() - 1);
    }

    function removeperioderow(me) {
        $(me).parent().parent().remove();
        reordertable("listPeriode", 1);
        $("#rowNoPeriode").val($("#rowNoPeriode").val() - 1);
    }

    function jsonBudget() {
        budget = '{"rs":[';
        firstime = true;
        var i = 0;
        $("#budgetlist > tbody > tr").each(function () {
            var tr = $(this);
            if (i > 0) {
                str = '';
                if (firstime) {
                    firstime = false;
                    str = ''
                } else {
                    firstime = false;
                    str = ','
                }

                var amtR = $(tr).find("td").eq(2).text();
                var amtD = $(tr).find("td").eq(3).text();

                var categId = $(tr).attr("data-categId");
                var amt = ($.trim(amtR) == "-") ? accounting.unformat(amtD) : accounting.unformat(amtR);
                var ck = $(tr).find("td").eq(7).children("input:last-child");

                budget += str + '{"categorieID":"' + categId + '"' +
                        ',"amount":"' + amt + '"}';
            } else {
                i++;
            }
        });
        budget += ']}';

        return budget;
    }

    function jsonPeriode() {
        periode = '{"rs":[';
        firstime = true;
        i = 0;
        $("#listPeriode > tbody > tr").each(function () {
            var tr = $(this);

            if (i > 0) {
                str = '';
                if (firstime) {
                    firstime = false;
                    str = ''
                } else {
                    firstime = false;
                    str = ','
                }
                periode += str + '{"periode":"' + $(tr).attr('data-periode') + '"' +
                        ',"startDate":"' + $(tr).find("td").eq(2).text() + '"' +
                        ',"endDate":"' + $(tr).find("td").eq(3).text() + '"}';
            } else {
                i++;
            }
        });
        periode += ']}';

        return periode;
    }

    function conf_update_annee() {
        if ($("#formnewAnnee").validationEngine("validate")) {
           confirmbox("update_annee()");
        }
    }

    function update_annee() {
        try {
            var frm_ = $("#formnewAnnee");
            var _data = new FormData(frm_[0]);
            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>generalite/update_year",
                type: "post",
                async: false,
                data: _data,
                processData: false,
                contentType: false,
                success: function (data) {
                    closepopupform();
                    unwait();
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                        ajaxview('<?php echo base_url(); ?>generalite/annee_scholaire_liste');
                    } else {
                        notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                    }
                }
            });
        } catch (err) {
            notify("<?php echo $this->lang->line('jsserverencountererror'); ?>" + err, null, "error");
        }
    }



</script>


