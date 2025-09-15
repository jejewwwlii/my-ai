var default_content = "";

$(document).ready(function() {

	checkURL();
	$('.sidebar-nav li a').click(function() {
		checkURL(this.hash);
	});

	// Filling in the default content
	default_content = $("#pageContent").html();
	setInterval("checkURL()", 250);

});

var last_url = "";
function checkURL(hash) {

	if (!hash) {
		hash = window.location.hash;
	}

	if (hash != last_url) {
		last_url = hash;

		if (hash == "") {
			$("#pageContent").html(default_content);
		} else {
			loadPage(hash);
		}
	}

}

function loadPage(url) {

	url = url.replace('#/', '');
	$('#loading').css('visibility', 'visible');

	$.ajax({
		type: "POST",
		url: "_framework/load_file.php",
		data: 'page=' + url,
		dataType: "html",
		success: function(msg) {
			if (parseInt(msg) != 0) {
				$('#pageContent').html(msg);
				$('#loading').css('visibility','hidden');
			}
		}
	})

}