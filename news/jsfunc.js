function show_emo(path) {
        var emo_url = './' + path + '/' + document.theAdminForm.after.options[document.theAdminForm.after.selectedIndex].value;
        document.images.emopreview.src = emo_url;
}

function setsmiley(text) {
	if (document.newsposting.news.createTextRange && document.newsposting.news.caretPos) {
		var caretPos = document.newsposting.news.caretPos;
		caretPos.text = caretPos.text.charAt(caretPos.text.length - 1) == ' ' ?
		text + ' ' : text;
	}
	else document.editfuspost.news.value += text;
	document.editfuspost.news.focus(caretPos)
}

function setsmiley2(text) {
	if (document.newsposting.fullnews.createTextRange && document.newsposting.fullnews.caretPos) {
		var caretPos = document.newsposting.fullnews.caretPos;
		caretPos.text = caretPos.text.charAt(caretPos.text.length - 1) == ' ' ?
		text + ' ' : text;
	}
	else document.editfuspost.fullnews.value += text;
	document.editfuspost.fullnews.focus(caretPos)
}

function setsmileyn(text) {
	if (document.newsposting.news.createTextRange && document.newsposting.news.caretPos) {
		var caretPos = document.newsposting.news.caretPos;
		caretPos.text = caretPos.text.charAt(caretPos.text.length - 1) == ' ' ?
		text + ' ' : text;
	}
	else document.newsposting.news.value += text;
	document.newsposting.news.focus(caretPos)
}

function storeCaret(text) {
	if (text.createTextRange) {
		text.caretPos = document.selection.createRange().duplicate();
	}
}

function setsmiley2n(text) {
	if (document.newsposting.fullnews.createTextRange && document.newsposting.fullnews.caretPos) {
		var caretPos = document.newsposting.fullnews.caretPos;
		caretPos.text = caretPos.text.charAt(caretPos.text.length - 1) == ' ' ?
		text + ' ' : text;
	}
	else document.newsposting.fullnews.value += text;
	document.newsposting.fullnews.focus(caretPos)
}

function submitonce(theform) {
	// if IE 4+ or NS 6+
	if (document.all || document.getElementById) {
		// hunt down "submit" and "reset"
		for (i=0;i<theform.length;i++) {
			var tempobj=theform.elements[i];
			if(tempobj.type.toLowerCase()=="submit"||tempobj.type.toLowerCase()=="reset") {
	 			//disable it
				tempobj.disabled=true;
			}
		}
	}
}

function check_if_selected() {
        var nonactive=true;
	// if IE 4+ or NS 6+
	if (document.all || document.getElementById) {
		// hunt down "checkbox"
		for (i=0;i<deleteform.length;i++) {
			var tempobj=deleteform.elements[i];
			if(tempobj.type.toLowerCase()=="checkbox") {
				//disable it
                                if (document.forms[ "deleteform" ].elements[tempobj.name].checked)
                                nonactive=false;
			}
		}
	}
        document.deleteform.deletebutton.disabled=nonactive;
}

function PreviewPost() {
        document.newsposting.action = "index.php?id=postnews&action=preview";
}

function PreviewEdit(rand) {

        document.editfuspost.action = "index.php?id=editposts2&num=" + rand + "&action=preview"
}

function Delete(){
  if(document.formpke.deleteuser.value == "no"){
     document.formpke.deleteuser.value = "yes";
  }else{
     document.formpke.deleteuser.value = "no";
  }
}
