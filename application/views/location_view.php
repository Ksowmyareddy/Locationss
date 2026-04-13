<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Location Management</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }

        body{
            background: linear-gradient(135deg, #eef4ff 0%, #f8fbff 100%);
            min-height:100vh;
            color:#1f2937;
        }

        .page-wrap{
            max-width:1100px;
            margin:0 auto;
            padding:40px 20px;
        }

        .topbar{
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:20px;
            margin-bottom:24px;
            flex-wrap:wrap;
        }

        .brand{
            display:flex;
            align-items:center;
            gap:14px;
        }

        .brand-icon{
            width:52px;
            height:52px;
            border-radius:14px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            display:flex;
            align-items:center;
            justify-content:center;
            color:#fff;
            font-size:24px;
            font-weight:700;
            box-shadow:0 10px 24px rgba(37,99,235,0.25);
        }

        .brand-text h1{
            font-size:28px;
            color:#0f172a;
            margin-bottom:4px;
            font-weight:700;
        }

        .brand-text p{
            color:#64748b;
            font-size:14px;
        }

        .top-badge{
            background:#ffffff;
            border:1px solid #dbeafe;
            color:#2563eb;
            padding:10px 16px;
            border-radius:999px;
            font-size:13px;
            font-weight:600;
            box-shadow:0 6px 16px rgba(15,23,42,0.05);
        }

        .main-grid{
            display:grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap:24px;
        }

        .card{
            background:#ffffff;
            border-radius:22px;
            box-shadow:0 16px 45px rgba(15,23,42,0.08);
            border:1px solid #e5eefc;
        }

        .card-header{
            padding:24px 24px 16px;
            border-bottom:1px solid #eef2f7;
        }

        .card-header h2{
            font-size:22px;
            color:#0f172a;
            margin-bottom:6px;
        }

        .card-header p{
            font-size:14px;
            color:#64748b;
            line-height:1.5;
        }

        .card-body{
            padding:24px;
        }

        .form-group{
            margin-bottom:20px;
        }

        .label-row{
            display:flex;
            align-items:center;
            justify-content:space-between;
            margin-bottom:8px;
        }

        .label-row label{
            font-size:14px;
            font-weight:600;
            color:#334155;
        }

        .hint{
            font-size:12px;
            color:#94a3b8;
        }

        .input-row{
            display:flex;
            gap:12px;
        }

        select,
        input{
            width:100%;
            height:48px;
            border:1px solid #cbd5e1;
            border-radius:12px;
            padding:0 14px;
            font-size:14px;
            color:#0f172a;
            background:#fff;
            outline:none;
            transition:0.2s ease;
        }

        select:focus,
        input:focus{
            border-color:#2563eb;
            box-shadow:0 0 0 4px rgba(37,99,235,0.12);
        }

        .small-btn{
            min-width:132px;
            height:48px;
            border:none;
            border-radius:12px;
            background:linear-gradient(135deg, #16a34a, #15803d);
            color:#fff;
            font-size:14px;
            font-weight:600;
            cursor:pointer;
            transition:0.2s ease;
            box-shadow:0 10px 20px rgba(22,163,74,0.18);
        }

        .small-btn:hover{
            transform:translateY(-1px);
            box-shadow:0 14px 24px rgba(22,163,74,0.22);
        }

        .save-btn{
            width:100%;
            height:52px;
            border:none;
            border-radius:14px;
            background:linear-gradient(135deg, #2563eb, #1d4ed8);
            color:#fff;
            font-size:15px;
            font-weight:700;
            cursor:pointer;
            transition:0.2s ease;
            margin-top:8px;
            box-shadow:0 12px 22px rgba(37,99,235,0.22);
        }

        .save-btn:hover{
            transform:translateY(-1px);
            box-shadow:0 16px 28px rgba(37,99,235,0.28);
        }

        .side-card{
            padding:24px;
            display:flex;
            flex-direction:column;
            justify-content:center;
            min-height:100%;
        }

        .side-title{
            font-size:20px;
            color:#0f172a;
            font-weight:700;
            margin-bottom:8px;
        }

        .side-subtitle{
            color:#64748b;
            font-size:14px;
            line-height:1.5;
            margin-bottom:18px;
        }

        .status-box{
            background:#f8fafc;
            border:1px dashed #cbd5e1;
            border-radius:16px;
            padding:22px;
            color:#475569;
            font-size:14px;
            line-height:1.8;
            min-height:180px;
            display:flex;
            align-items:center;
        }

        .empty-state{
            color:#94a3b8;
        }

        .success-title{
            display:block;
            font-size:18px;
            color:#0f172a;
            font-weight:700;
            margin-bottom:12px;
        }

        .saved-line b{
            color:#0f172a;
        }

        .footer-note{
            margin-top:16px;
            font-size:12px;
            color:#94a3b8;
            text-align:center;
        }

        @media (max-width: 900px){
            .main-grid{
                grid-template-columns:1fr;
            }
        }

        @media (max-width: 640px){
            .input-row{
                flex-direction:column;
            }

            .small-btn{
                width:100%;
            }

            .brand-text h1{
                font-size:24px;
            }
        }
    </style>
</head>
<body>

<div class="page-wrap">

    <div class="topbar">
        <div class="brand">
            <div class="brand-icon">L</div>
            <div class="brand-text">
                <h1>Location Management</h1>
            </div>
        </div>
       

    <div class="main-grid">

        <div class="card">
            <div class="card-header">
                <h2>Select Location</h2>
                <p>Choose a country, then state, then city.</p>
            </div>

            <div class="card-body">

                <div class="form-group">
                    <div class="label-row">
                        <label for="country">Country</label>
                        <span class="hint">Required</span>
                    </div>
                    <div class="input-row">
                        <select id="country">
                            <option value="">Select Country</option>
                            <?php foreach($countries as $c): ?>
                                <option value="<?= $c->id ?>"><?= $c->name ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <div class="label-row">
                        <label for="state">State</label>
                        <span class="hint">Choose or add</span>
                    </div>
                    <div class="input-row">
                        <select id="state">
                            <option value="">Select State</option>
                        </select>
                        <button type="button" class="small-btn" id="addStateBtn">+ Add State</button>
                    </div>
                </div>

                <div class="form-group">
                    <div class="label-row">
                        <label for="city">City</label>
                        <span class="hint">Choose or add</span>
                    </div>
                    <div class="input-row">
                        <select id="city">
                            <option value="">Select City</option>
                        </select>
                        <button type="button" class="small-btn" id="addCityBtn">+ Add City</button>
                    </div>
                </div>

                <button class="save-btn" id="saveBtn">Save Selected Location</button>

                
            </div>
        </div>

        <div class="card">
            <div class="side-card">
                <div class="side-title">Saved Details</div>
                <div class="side-subtitle">
                    Data will appear here only after you click the save button.
                </div>

                <div class="status-box" id="result">
                    <span class="empty-state">No data saved yet.</span>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
$(function(){

    $('#country').change(function(){
        var id = $(this).val();

        $('#state').html('<option value="">Loading...</option>');
        $('#city').html('<option value="">Select City</option>');

        if(id == ''){
            $('#state').html('<option value="">Select State</option>');
            $('#city').html('<option value="">Select City</option>');
            return;
        }

        $.post("<?= base_url('location/getStates') ?>", {country_id:id}, function(data){
            var states = JSON.parse(data);
            var html = '<option value="">Select State</option>';

            $.each(states, function(i, s){
                html += '<option value="'+s.id+'">'+s.name+'</option>';
            });

            $('#state').html(html);
            $('#city').html('<option value="">Select City</option>');
        });
    });

    $('#state').change(function(){
        var id = $(this).val();

        $('#city').html('<option value="">Loading...</option>');

        if(id == ''){
            $('#city').html('<option value="">Select City</option>');
            return;
        }

        $.post("<?= base_url('location/getCities') ?>", {state_id:id}, function(data){
            var cities = JSON.parse(data);
            var html = '<option value="">Select City</option>';

            $.each(cities, function(i, c){
                html += '<option value="'+c.id+'">'+c.name+'</option>';
            });

            $('#city').html(html);
        });
    });

    $('#addStateBtn').click(function(){
        var state = prompt("Enter State Name:");
        var country_id = $('#country').val();

        if(!country_id){
            alert("Please select country first");
            return;
        }

        if(state && state.trim() !== ''){
            $.post("<?= base_url('location/addState') ?>",
            {state:state, country_id:country_id},
            function(res){
                var r = JSON.parse(res);

                if(r.status == 'exists'){
                    alert('State already exists');
                } else if(r.status == 'success'){
                    alert('State added successfully');
                } else {
                    alert('Something went wrong');
                }

                $('#country').trigger('change');
            });
        }
    });

    $('#addCityBtn').click(function(){
        var city = prompt("Enter City Name:");
        var state_id = $('#state').val();

        if(!state_id){
            alert("Please select state first");
            return;
        }

        if(city && city.trim() !== ''){
            $.post("<?= base_url('location/addCity') ?>",
            {city:city, state_id:state_id},
            function(res){
                var r = JSON.parse(res);

                if(r.status == 'exists'){
                    alert('City already exists');
                } else if(r.status == 'success'){
                    alert('City added successfully');
                } else {
                    alert('Something went wrong');
                }

                $('#state').trigger('change');
            });
        }
    });

    $('#saveBtn').click(function(){
        var country = $('#country option:selected').text();
        var state   = $('#state option:selected').text();
        var city    = $('#city option:selected').text();

        if(!$('#country').val() || !$('#state').val() || !$('#city').val()){
            alert("Please select all fields");
            return;
        }

        $('#result').html(
            '<div>' +
                '<span class="success-title">Location Saved Successfully</span>' +
                '<div class="saved-line"><b>Country:</b> ' + country + '</div>' +
                '<div class="saved-line"><b>State:</b> ' + state + '</div>' +
                '<div class="saved-line"><b>City:</b> ' + city + '</div>' +
            '</div>'
        );
    });

});
</script>

</body>
</html>