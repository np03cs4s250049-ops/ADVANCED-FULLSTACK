// Paste this file into the main JS file of a new local Figma Design development plugin.
async function main() {
  const regular={family:"Inter",style:"Regular"}, bold={family:"Inter",style:"Semi Bold"};
  await figma.loadFontAsync(regular);await figma.loadFontAsync(bold);
  const color=h=>({r:parseInt(h.slice(0,2),16)/255,g:parseInt(h.slice(2,4),16)/255,b:parseInt(h.slice(4,6),16)/255});
  const paint=h=>[{type:"SOLID",color:color(h)}];
  const C={bg:"F7F9FC",ink:"192B45",muted:"53647B",white:"FFFFFF",blue:"2056B6",dark:"152D54",border:"DFE6EE",pale:"E8EFFD",red:"A6212D",green:"155C38"};
  const frames={}, links=[];
  function rect(p,name,x,y,w,h,fill,r=0,stroke=null){const n=figma.createRectangle();n.name=name;n.resize(w,h);n.x=x;n.y=y;n.fills=paint(fill);n.cornerRadius=r;if(stroke){n.strokes=paint(stroke);n.strokeWeight=1;}p.appendChild(n);return n}
  function text(p,str,x,y,size=14,fill=C.ink,weight=false){const n=figma.createText();n.fontName=weight?bold:regular;n.fontSize=size;n.characters=str;n.fills=paint(fill);p.appendChild(n);n.x=x;n.y=y;return n}
  function hit(p,x,y,w,h,to){const n=rect(p,"Tap → "+to,x,y,w,h,C.white);n.fills=[{type:"SOLID",color:color(C.white),opacity:0}];links.push([n,to]);return n}
  function component(n,fill,ink){const f=figma.createComponent();f.name=n;f.resize(350,48);f.fills=paint(fill);f.cornerRadius=12;const t=text(f,n,0,0,15,ink,true);t.x=(350-t.width)/2;t.y=(48-t.height)/2;return f}
  const primary=component("Primary button",C.blue,C.white), secondary=component("Secondary button",C.white,C.ink);
  primary.x=-450;primary.y=0;secondary.x=-450;secondary.y=70;secondary.strokes=paint(C.border);
  function button(p,label,x,y,w,to,secondaryFlag=false){const f=(secondaryFlag?secondary:primary).createInstance();p.appendChild(f);f.resize(w,48);f.x=x;f.y=y;f.name=label;const t=f.findOne(n=>n.type==="TEXT");if(t){t.characters=label;t.x=(w-t.width)/2;}if(to)hit(p,x,y,w,48,to);return f}
  function screen(key,title,subtitle,active="Home"){
    const f=figma.createFrame();f.name=key;f.resize(390,844);f.fills=paint(C.bg);f.clipsContent=true;f.x=(Object.keys(frames).length%4)*430;f.y=Math.floor(Object.keys(frames).length/4)*900;frames[key]=f;
    rect(f,"Header",0,0,390,78,C.white);text(f,"Institute",20,31,19,C.ink,true);rect(f,"Avatar",330,22,38,38,C.pale,19);text(f,"ST",340,33,13,C.blue,true);
    text(f,title,20,101,26,C.ink,true);text(f,subtitle,20,140,13,C.muted);
    rect(f,"Bottom navigation",0,772,390,72,C.white);const nav=[["⌂","Home"],["▤","Courses"],["♙","Students"],["○","Profile"]];
    nav.forEach(([icon,label],i)=>{if(label===active)rect(f,"Selected",i*97.5+4,776,89,64,C.pale,12);text(f,icon,i*97.5+38,782,22,label===active?C.blue:C.muted,true);text(f,label,i*97.5+22,812,11,label===active?C.blue:C.muted,true);hit(f,i*97.5,772,97.5,72,label);});return f;
  }
  function card(f,name,meta,level,y,to){rect(f,name,20,y,350,88,C.white,14,C.border);text(f,name,36,y+14,16,C.ink,true);text(f,meta,36,y+48,13,C.muted);rect(f,"Difficulty",277,y+45,76,25,C.pale,13);text(f,level,287,y+50,12,C.blue,true);text(f,"›",345,y+12,22,C.muted);if(to)hit(f,20,y,350,88,to)}
  function input(f,label,value,y,error=false,to=null){text(f,label,20,y,13,C.ink,true);rect(f,label+" field",20,y+22,350,46,C.white,10,error?C.red:C.border);text(f,value,33,y+36,14,value.includes("Enter")?C.muted:C.ink);if(error)text(f,"Required — enter a valid "+label.toLowerCase().replace(" *","")+".",20,y+73,11,C.red);if(to)hit(f,20,y+22,350,46,to)}
  const home=screen("Home","Good morning, staff","Manage courses and student records.");
  rect(home,"Featured action",20,179,350,156,C.dark,18);text(home,"Training management",38,197,20,C.white,true);text(home,"Create a course in a few steps.",38,231,13,"DCE8FB");button(home,"+ Add course",38,268,314,"Add course",true);
  rect(home,"Courses metric",20,352,168,88,C.white,14,C.border);text(home,"3",35,365,26,C.ink,true);text(home,"Courses",35,404,13,C.muted);hit(home,20,352,168,88,"Courses");
  rect(home,"Students metric",202,352,168,88,C.white,14,C.border);text(home,"23",217,365,26,C.ink,true);text(home,"Students",217,404,13,C.muted);hit(home,202,352,168,88,"Students");
  text(home,"Recent courses",20,462,17,C.ink,true);card(home,"Laravel Essentials","4 weeks · Rs. 1200","Easy",494,"Course details");card(home,"Advanced Laravel","8 weeks · Rs. 2500","Hard",594,"Course details");button(home,"View all courses",20,700,350,"Courses",true);
  function listing(key,query,difficulty,sort,items){const f=screen(key,"Courses","Find and manage training.","Courses");input(f,"Search courses",query,179,false,key==="Courses"?"Search results":null);rect(f,"Filter",20,260,167,47,C.white,10,C.border);rect(f,"Sort",202,260,168,47,C.white,10,C.border);text(f,difficulty+"  ▾",32,275,13,C.ink,true);text(f,sort+"  ▾",214,275,13,C.ink,true);hit(f,20,260,167,47,"Filtered results");hit(f,202,260,168,47,"Filtered results");text(f,items.length+" results",20,322,13,C.muted);items.forEach((a,i)=>card(f,a[0],a[1],a[2],350+i*99,"Course details"));button(f,"+ Add course",20,697,350,"Add course");return f}
  const all=[["Laravel Essentials","4 weeks · Rs. 1200","Easy"],["Advanced Laravel","8 weeks · Rs. 2500","Hard"],["Database Design","5 weeks · Rs. 1800","Medium"]];
  listing("Courses","Enter course name","All levels","Recent",all);listing("Search results","Laravel","All levels","Recent",all.slice(0,2));listing("Filtered results","Laravel","Easy","Name A–Z",all.slice(0,1));
  const detail=screen("Course details","Laravel Essentials","Build a practical MVC application.","Courses");rect(detail,"Detail card",20,184,350,325,C.white,14,C.border);[["Difficulty","Easy"],["Duration","4 weeks"],["Fee","Rs. 1,200"],["Status","Active"]].forEach(([a,b],i)=>{text(detail,a,38,204+i*72,12,C.muted);text(detail,b,38,224+i*72,17,C.ink,true)});button(detail,"Back to courses",20,536,350,"Courses",true);
  function form(key,state){const f=screen(key,"Add course","Enter the course information.","Courses");const filled=state==="filled",err=state==="error";input(f,"Course name *",filled?"Web Development":"Enter course name",178,err,err?"Corrected form":null);input(f,"Description",filled?"Introduction to web development":"Enter description",err?278:263,false);input(f,"Duration (weeks) *",filled?"4":"Enter duration",err?363:348,err,err?"Corrected form":null);input(f,"Fee (Rs.) *",filled?"1200":"Enter fee",err?463:433,err,err?"Corrected form":null);input(f,"Difficulty *","Easy   ▾",err?563:518);button(f,"Cancel",20,688,166,"Home",true);button(f,"Save course",202,688,168,filled?"Success":"Validation error");return f}
  form("Add course","empty");form("Validation error","error");form("Corrected form","filled");
  const success=screen("Success","Course created","Web Development has been added.","Courses");rect(success,"Confirmation",20,200,350,174,"E5F5EC",16);text(success,"✓",173,216,44,C.green,true);text(success,"Saved successfully",104,280,19,C.green,true);button(success,"View courses",20,404,350,"Courses");button(success,"Back to home",20,466,350,"Home",true);
  const students=screen("Students","Students","Shared institute records.","Students");input(students,"Search students","Enter name or email",179);card(students,"Asha Sharma","asha@example.com","Student",270);card(students,"Mina Rai","mina@example.com","Student",370);card(students,"Nima Thapa","nima@example.com","Student",470);
  const profile=screen("Profile","Profile","Your institute account.","Profile");rect(profile,"Account",20,180,350,120,C.white,14,C.border);text(profile,"Staff member",36,201,19,C.ink,true);text(profile,"Regular user",36,238,13,C.muted);text(profile,"Own courses · Shared students",36,263,13,C.muted);
  for(const [node,to] of links){const destination=frames[to];if(!destination)continue;await node.setReactionsAsync([{trigger:{type:"ON_CLICK"},actions:[{type:"NODE",destinationId:destination.id,navigation:"NAVIGATE",transition:null,preserveScrollPosition:false}]}]);}
  figma.currentPage.selection=[home];figma.viewport.scrollAndZoomIntoView(Object.values(frames));figma.closePlugin("Mobile screens and prototype links created. Open Home in Present mode.");
}
main().catch(e=>figma.closePlugin("Could not finish: "+e.message));
