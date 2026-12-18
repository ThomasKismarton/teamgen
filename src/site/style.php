<?php
header("Content-type: text/css");
?>
:root {
  --bug: #bdc45b;
  --dark: #442d04;
  --dragon: #8c79dc;
  --electric: #f8c81d;
  --fairy:	#f0aee1;
  --fighting:	#6d2818;
  --fire:	#df2c04;
  --flying:	#84afff;
  --ghost:	#5d66a6;
  --grass:	#57a031;
  --ground:	#d1b85e;
  --ice:	#81e0e5;
  --normal:	#c3c2a4;
  --poison:	#9345b3;
  --psychic:	#ff398b;
  --rock:	#b29e59;
  --steel:	#B7B7CE;
  --water:	#3578f4;
}

body {
  background-color: #1F363D;
}

.fontWrapper {
  font-family: sans-serif; 
}

.nameplate {
  margin-bottom: 5px;
  padding: 4px;
  border: solid;
  border-radius: 10px;
  background-color: white;
  text-align: center;
  width: 40%
}

.labelForm {
  border: solid;
  border-radius: 10px;
  padding: 10px;
}

.stackedLabel {
  margin: 5px;
}

.img {
  margin-top: 50px;
  width: fit-content;
}

.pokeholder {
  display: flex;
  flex-wrap: wrap;
  height: 60%;
  width: 100%
}

.pokemon {
  width: 30%;
  height: auto;
  max-height: 40%;
  display: flex;
  flex-wrap: wrap;
  padding: 10px;
  margin: 5px;
  align-items: left;
  border-width: thick;
  border: solid;
  border-radius: 10px;
}

.move {
  padding: 2px;
  margin: 2px;
  border: solid;
  border-radius: 5px;
  background-color: white;
  text-align: left;
  width: 60%
}

.item {
  padding: 2px;
  top-padding: 16px;
  margin: 2px;
  border: solid;
  border-radius: 5px;
  background-color: #e8d4a2;
  text-align: left;
  width: 60%
}

.left_wrapper {
  width: 50%;
  display: flex;
  flex-direction: column;
  justify-content: flex-start;
  align-items: flex-start;
}
 
.right_wrapper {
  width: 50%;
  align-items: center;
}
