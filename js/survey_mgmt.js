function showhide(id) {
  var element;
  element = document.getElementById(id);
  if(element.style.display != 'none') {
    element.style.display='none';
  } else {
    element.style.display='';
  }
}

function toggle_all_in(id) {
  var element;
  var inputs;
  var i;
  var newstate = true;
  var tmp;

  // load element that contains the checkboxes
  element = document.getElementById(id);

  // load every input element of the parent element
  inputs = element.getElementsByTagName("input");

  // check if it's a checkbox, if yes, set or unset it
  if(inputs[0].checked == true) {
    newstate = false;
  }
  for(i=0;i < inputs.length;i++) {
    if(inputs[i].type == "checkbox") {
      inputs[i].checked = newstate;
    }
  }
}


function switch_arrow(element) {
  var img = element.style.backgroundImage;
  if(img.search(/arrow_right.png/) != -1) {
    element.style.backgroundImage = img.replace("arrow_right.png", "arrow_down.png");
  } else {
    element.style.backgroundImage = img.replace("arrow_down.png", "arrow_right.png");
  }
}


function survey_check_selection_form(element) {
  // omit when survey_resume fired
  if(element.elements['resume_survey_submitted']) {
    return true;
  }
  var inputs = element.getElementsByTagName('input');
  for(i=0;i < inputs.length;i++) {
    if(inputs[i].type == 'checkbox') {
      if(inputs[i].checked == true) {
        return true;
      }
    }
  }
  var lang = get_current_language();
  switch(lang) {
    case 'de':
      alert('Bitte mindestens ein Element wählen.');
      break;
    case 'fr':
      alert('Veuillez cocher au moins un élément.');
      break;
    case 'it':
      alert('Si prega di segnare almeno un elemento.');
      break; 
  }
  return false;
}


function change_id_name(element, newid) {
  element.id = newid;
  //element.name = newid;
}

function get_current_language() {
  var search_url=window.location.search.substring(1);
  if(search_url == ""){
    return "de";
  }
  values = search_url.split('&');
  for(i=0;i<values.length;i++) {
    para = values[i].split("=");
    if(para[0]=="lang"){
      return para[1];
    }
  }
}
