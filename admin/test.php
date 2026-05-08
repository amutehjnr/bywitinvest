<script language="JavaScript" type="text/JavaScript">
    function optionsAlert(){
        var e = document.getElementById("catselect");
        var strUser = e.options[e.selectedIndex].value;
        
        window.location.href="test.php?type="+strUser;
    }
</script>
<form name="scriptform" method="POST">
<div class="form-group row">
<label class="col-sm-2 col-form-label">Select Crypto to Deposit</label>
<div class="col-sm-10">
        <select id="catselect" onchange="optionsAlert()" class="form-control" >
                <option value="BTC">BTC</option>
                    <option value="ETH">ETH</option>

        </select>
    </div>
</div>
</form>