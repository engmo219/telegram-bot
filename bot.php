<?php

include "config.php";
include "functions.php";

$update=json_decode(
file_get_contents("php://input"),
true
);

$message=$update["message"]??[];

$text=$message["text"]??"";

$chat=$message["chat"]["id"]??"";

$user=$message["from"]["id"]??"";

$msgid=$message["message_id"]??"";

$name=$message["from"]["first_name"]??"";


/* تحميل البيانات */

$bad=load("data/badwords.json");
$spam=load("data/spam.json");
$admins=load("data/admins.json");

if(!$bad)$bad=[];
if(!$spam)$spam=[];
if(!$admins)$admins=[];

$isAdmin=
in_array($user,$admins)
|| $user==$owner;


/* ترحيب */

if(isset($message["new_chat_members"])){

bot("sendMessage",[

"chat_id"=>$chat,

"text"=>"أهلاً ".$name." 👋"

]);

}


/* منع الروابط */

if(
strpos($text,"http")!==false
||
strpos($text,"t.me")!==false
){

bot("deleteMessage",[

"chat_id"=>$chat,
"message_id"=>$msgid

]);

bot("sendMessage",[

"chat_id"=>$chat,

"text"=>"ممنوع الروابط"

]);

}


/* إضافة كلمة */

if(
str_starts_with(
$text,
"/addword"
)
&&
$isAdmin
){

$word=trim(
str_replace(
"/addword",
"",
$text
));

if($word!=""){

$bad[]=$word;

$bad=array_unique(
$bad
);

save(
"data/badwords.json",
$bad
);

bot(
"sendMessage",
[
"chat_id"=>$chat,
"text"=>"تم إضافة ".$word
]
);

}

}


/* حذف كلمة */

if(
str_starts_with(
$text,
"/delword"
)
&&
$isAdmin
){

$word=trim(
str_replace(
"/delword",
"",
$text
));

$key=
array_search(
$word,
$bad
);

if($key!==false){

unset(
$bad[$key]
);

save(
"data/badwords.json",
array_values(
$bad
)
);

bot(
"sendMessage",
[
"chat_id"=>$chat,
"text"=>"تم حذف ".$word
]
);

}

}


/* عرض الكلمات */

if($text=="/words"){

bot("sendMessage",[

"chat_id"=>$chat,

"text"=>
implode(
"\n",
$bad
)

]);

}


/* فحص الكلمات */

foreach($bad as $word){

if(
stripos(
$text,
$word
)!==false
){

bot("deleteMessage",[

"chat_id"=>$chat,
"message_id"=>$msgid

]);

bot("sendMessage",[

"chat_id"=>$chat,

"text"=>"ممنوع استخدام هذه الكلمة"

]);

break;

}

}


/* سبام */

$time=time();

if(!isset($spam[$user])){

$spam[$user]=[];

}

$spam[$user][]=$time;

$spam[$user]=array_filter(
$spam[$user],
fn($t)=>$time-$t<10
);

save(
"data/spam.json",
$spam
);

if(
count(
$spam[$user]
)>5
){

bot(
"restrictChatMember",
[

"chat_id"=>$chat,

"user_id"=>$user,

"permissions"=>json_encode([
"can_send_messages"=>false
]),

"until_date"=>
time()+600

]
);

}


/* ban */

if(
$text=="/ban"
&&
$isAdmin
){

$reply=
$message[
"reply_to_message"
];

$id=
$reply[
"from"
]["id"];

bot(
"banChatMember",
[
"chat_id"=>$chat,
"user_id"=>$id
]
);

}


/* mute */

if(
$text=="/mute"
&&
$isAdmin
){

$reply=
$message[
"reply_to_message"
];

$id=
$reply[
"from"
]["id"];

bot(
"restrictChatMember",
[
"chat_id"=>$chat,
"user_id"=>$id,
"permissions"=>
json_encode([
"can_send_messages"=>false
])
]
);

}


/* id */

if(
$text=="/id"
){

bot(
"sendMessage",
[
"chat_id"=>$chat,
"text"=>"ID: ".$user
]
);

}


/* add admin */

if(
str_starts_with(
$text,
"/addadmin"
)
&&
$user==$owner
){

$id=
trim(
str_replace(
"/addadmin",
"",
$text
));

$admins[]=$id;

$admins=
array_unique(
$admins
);

save(
"data/admins.json",
$admins
);

}


/* delete admin */

if(
str_starts_with(
$text,
"/deladmin"
)
&&
$user==$owner
){

$id=
trim(
str_replace(
"/deladmin",
"",
$text
));

$key=
array_search(
$id,
$admins
);

if(
$key!==false
){

unset(
$admins[$key]
);

save(
"data/admins.json",
array_values(
$admins
));

}

}


/* عرض الأدمنز */

if(
$text=="/admins"
){

bot(
"sendMessage",
[
"chat_id"=>$chat,
"text"=>
implode(
"\n",
$admins
)
]
);

}