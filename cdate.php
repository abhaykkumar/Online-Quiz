<script language="javascript">

var mins
var secs;

function myfm() {
 	mins = 1 * m("1"); // change minutes here
 	secs = 0 + s(":01"); 
 	redo();
}

function m(obj) {
 	for(var i = 0; i < obj.length; i++) {
  		if(obj.substring(i, i + 1) == ":")
  		break;
 	}
 	return(obj.substring(0, i));
}

function s(obj) {
 	for(var i = 0; i < obj.length; i++) {
  		if(obj.substring(i, i + 1) == ":")
  		break;
 	}
 	return(obj.substring(i + 1, obj.length));
}

function dis(mins,secs) {
 	var disp;
 	if(mins <= 9) {
  		disp = " 0";
 	} else {
  		disp = " ";
 	}
 	disp += mins + " .";
 	if(secs <= 9) {
  		disp += "0" + secs;
 	} else {
  		disp += secs;
 	}
 	return(disp);
}

function redo() {
 	secs--;
 	if(secs == -1) {
  		secs = 59;
  		mins--;
 	}
 	document.myfm.disp.value = dis(mins,secs); // setup additional displays here.
 	if((mins == 0) && (secs == 0)) {
                               window.alert(" Hey Time is up. Press OK to continue."); 
								//window.open('thread_insert.php')
								window.location="quiz.php";
                                 document.getElementById('form').submit();
  		 //window.location = "../Model/CheckAnswer.php" // redirects to specified page once timer ends and ok button is pressed
 	} else {
 		myfm = setTimeout("redo()",1000);
			window.open('thread_insert.php')
 	}
}

function init() {
  myfm();
}
window.onload = init;
</script>

<div id="div1" style="margin-left:1000"><form name="myfm">
         <span class="labe">Remaining Time</span>:
         <input name="disp" type="text" class="clock" id="txt" value="10:00" size="5" readonly="true" align="right" border="1" />
         <span class="labe">Minutes</span>
          </form></div>

		  