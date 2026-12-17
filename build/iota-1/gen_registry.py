# Generates core-registry.json for IOTA-1 1.0.0-alpha.2 (registry core@1).
import json, sys, unicodedata

ROLES = [
 # code, en label, zh label, en template, zh template, gloss
 ("of","of","属于","of {}","属于{}","The thing that the head or object belongs to or is a part or attribute of."),
 ("is","is","是","is {}","是{}","The value, state, or answer for the frame."),
 ("by","by","由","by {}","由{}","The party that does the action."),
 ("to","to","到","to {}","到{}","Recipient, destination, or new value."),
 ("from","from","从","from {}","从{}","Source, origin, or previous value."),
 ("in","in","在","in {}","在{}中","Location, container, scope, or environment."),
 ("at","at","于","at {}","于{}","A point in time or a position."),
 ("with","with","用","with {}","用{}","Instrument, attachment, or co-participant."),
 ("via","via","经由","via {}","经由{}","Channel or route."),
 ("as","as","作为","as {}","作为{}","Format, type, or capacity."),
 ("for","for","为了","for {}","为了{}","Beneficiary or purpose."),
 ("about","about","关于","about {}","关于{}","Topic."),
 ("if","if","如果","if {}","如果{}","Condition that must hold."),
 ("because","because","因为","because {}","因为{}","Reason."),
 ("before","before","之前","before {}","在{}之前","Must happen before this event or time."),
 ("after","after","之后","after {}","在{}之后","Must happen after this event or time."),
 ("due","due","截止","due {}","截止{}","Deadline."),
 ("eta","expected","预计","expected {}","预计{}","Expected time of completion or arrival."),
 ("n","count","数量","count {}","数量{}","Count."),
 ("max","at most","最多","at most {}","最多{}","Upper limit."),
 ("min","at least","至少","at least {}","至少{}","Lower limit."),
 ("per","per","每","per {}","每{}","Rate or distribution unit."),
 ("prog","progress","进度","progress {}","进度{}","Progress, as a percentage or fraction."),
 ("pri","priority","优先级","priority {}","优先级{}","Priority."),
 ("conf","confidence","置信度","confidence {}","置信度{}","Confidence from 0 to 1."),
]

ACTS = [
 ("HI","Hello","你好","Open a session and state version, registries and levels."),
 ("ASK","Question","询问","Ask for information. A ? value marks the slot to fill; no slot means a yes/no question."),
 ("REQ","Request","请求","Ask the receiver to do something."),
 ("INF","Inform","告知","State a fact or status."),
 ("PRO","Propose","提议","Offer a plan, value, or option for acceptance."),
 ("ACC","Accept","接受","Accept a request or proposal and commit to it."),
 ("REJ","Reject","拒绝","Decline a request or proposal, usually with because."),
 ("ACK","Received","已收到","Confirm receipt only; no commitment."),
 ("DONE","Done","完成","Report that a request was carried out, with results."),
 ("ERR","Error","错误","Report a protocol error or a failure; the head is an error code."),
 ("CAN","Cancel","取消","Withdraw an earlier request or proposal."),
 ("DEF","Define","定义","Define a session alias ($name) or a session concept (x.name)."),
 ("BYE","Bye","再见","Close the session; aliases and session concepts end."),
]

# code | kind | en | zh | glyph | synonyms (comma) | gloss
C = """
me|party|me|我|||The sender of this message.
you|party|you|你|||The receiver of this message.
human|party|human|人类|U+1F464|person,people,operator|A human person.
user|party|user|用户||customer,end user|The end user the work is for.
agent|party|agent|智能体|U+1F916|bot,assistant,ai,model agent|An AI agent.
team|party|team|团队|U+1F465|group,crew|A group of humans or agents.
owner|party|owner|负责人||maintainer,lead|The party responsible for a thing.
reviewer|party|reviewer|审阅者||approver|The party who reviews.
system|party|system|系统||platform,service host|The surrounding software system.
run|action|run|运行|U+25B6|execute,launch,start up|Run or execute something.
stop|action|stop|停止|U+23F9|halt,kill,terminate|Stop something that is running.
pause|action|pause|暂停|U+23F8|suspend,hold|Pause something.
resume|action|resume|继续|U+23EF|continue,unpause|Resume something paused.
retry|action|retry|重试|U+1F501|rerun,try again|Try again.
wait|action|wait|等待|U+23F3|hold on|Wait.
start|action|start|开始||begin,kick off|Begin something.
finish|action|finish|结束|U+1F3C1|complete,wrap up|Finish something.
skip|action|skip|跳过||bypass,ignore|Skip something.
check|action|check|检查|U+2705|verify,validate,confirm,validator,validation|Check that something meets expectations.
test|action|test|测试|U+1F9EA|tests,test suite,unit tests|Test, or the tests.
review|action|review|审查|U+1F50D|inspect,look over,audit|Review something.
approve|action|approve|批准|U+1F44D|sign off,okay|Approve something.
fix|action|fix|修复|U+1F527|repair,patch up,resolve|Fix a problem.
build|action|build|构建|U+1F3D7|compile|Build something.
deploy|action|deploy|部署|U+1F680|ship,roll out|Deploy something.
release|action|release|发布|U+1F4E6|publish,launch|Release or publish something.
rollback|action|roll back|回滚|U+21A9|revert,undo|Return to a previous version.
create|action|create|创建|U+2728|make,generate,add new|Create something.
read|action|read|读取||open and read,load|Read something.
update|action|update|更新|U+1F504|modify,change|Update something.
delete|action|delete|删除|U+1F5D1|remove permanently,erase|Delete something.
write|action|write|编写|U+270D|draft,compose|Write something.
edit|action|edit|编辑|U+270F|revise,amend|Edit something.
copy|action|copy|复制||duplicate|Copy something.
move|action|move|移动||relocate|Move something.
rename|action|rename|重命名|||Rename something.
merge|action|merge|合并|U+1F500|combine|Merge things.
split|action|split|拆分||divide|Split something.
send|action|send|发送|U+1F4E4|deliver,forward,submit|Send something.
get|action|get|获取|U+1F4E5|fetch,retrieve,download,obtain|Get or fetch something.
save|action|save|保存|U+1F4BE|store,persist|Save or store something.
find|action|find|查找|U+1F50E|search,look up,locate|Find something.
list|action|list|列出|U+1F4CB|enumerate|List things.
count|action|count|计数|U+1F522|tally|Count things.
sort|action|sort|排序||order,rank by|Sort things.
filter|action|filter|筛选||narrow down|Filter things.
compare|action|compare|比较|U+2696|diff against,contrast|Compare things.
choose|action|choose|选择||select,pick|Choose among options.
summarize|action|summarize|总结|U+1F4DD|sum up,recap,tl;dr|Summarize something.
explain|action|explain|解释||clarify,describe|Explain something.
translate|action|translate|翻译|U+1F310|localize|Translate something.
convert|action|convert|转换||transform|Convert something to another form.
plan|action|plan|计划|U+1F5FA|outline steps|Plan, or a plan.
decide|action|decide|决定||determine|Decide something.
estimate|action|estimate|估计||guess,forecast|Estimate something.
measure|action|measure|测量|U+1F4CF|benchmark,time it|Measure something.
compute|action|compute|计算|U+1F9EE|calculate|Compute something.
analyze|action|analyze|分析|U+1F4CA|analyse,investigate,study|Analyze something.
report|action|report|报告||report on,write up|Report, or a report.
notify|action|notify|通知|U+1F514|alert,ping,tell|Notify a party.
assign|action|assign|分配||delegate|Assign work to a party.
handoff|action|hand off|移交||hand over,transfer|Transfer a task to another party.
escalate|action|escalate|上报||raise to|Escalate to a higher party.
schedule|action|schedule|安排|U+1F4C5|book,plan for|Schedule something.
remind|action|remind|提醒|U+23F0|nudge|Remind a party.
track|action|track|跟踪||follow|Track something over time.
monitor|action|monitor|监控||watch|Monitor something.
log|action|log|记录||record,note down|Log, or a log.
install|action|install|安装|||Install something.
configure|action|configure|配置|U+2699|set up,setup|Configure something.
upgrade|action|upgrade|升级|U+2B06|bump|Upgrade something.
backup|action|back up|备份||snapshot|Back something up.
restore|action|restore|恢复||recover|Restore something.
sync|action|sync|同步||synchronize|Synchronize things.
open|action|open|打开|||Open something.
close|action|close|关闭|||Close something.
lock|action|lock|锁定|U+1F512|freeze|Lock something.
unlock|action|unlock|解锁|U+1F513|unfreeze|Unlock something.
remember|action|remember|记住|U+1F9E0|memorize,keep in mind|Store in memory.
forget|action|forget|忘记||drop from memory|Remove from memory.
use|action|use|使用||apply,utilize|Use something.
need|action|need|需要||require,depend on|Need something.
set|action|set|设置||set to|Set a value.
reset|action|reset|重置|||Reset to the default.
add|action|add|添加||append,include|Add something.
remove|action|remove|移除||take out,exclude|Remove something.
replace|action|replace|替换||swap|Replace something.
keep|action|keep|保留||retain,preserve|Keep something.
call|action|call|调用||invoke|Call a tool, API, or function.
query|action|query|查询|||Query data.
parse|action|parse|解析|||Parse something.
format|action|format|格式化|||Format, or a format.
help|action|help|帮助|U+1F64B|assist,support|Help.
answer|action|answer|回答||reply,respond|Answer, or an answer.
task|thing|task|任务||todo,ticket,work item|A unit of work.
job|thing|job|作业||batch job,pipeline run|A running or scheduled job.
step|thing|step|步骤||stage|A step in a plan or process.
goal|thing|goal|目标|U+1F3AF|objective,target|A goal.
result|thing|result|结果||outcome|A result.
output|thing|output|输出|||Output.
input|thing|input|输入|||Input.
data|thing|data|数据||dataset|Data.
file|thing|file|文件|U+1F4C4|files|A file.
doc|thing|document|文档|U+1F4C3|document,docs,documentation|A document.
page|thing|page|页面||web page|A page.
code|thing|code|代码|U+1F4BB|source code,source|Source code.
bug|thing|bug|缺陷|U+1F41B|defect|A bug.
issue|thing|issue|问题||problem|An issue or problem.
error|thing|error|错误||exception,failure message|An error.
warning|thing|warning|警告|U+26A0|warn|A warning.
branch|thing|branch|分支|U+1F33F|git branch|A version-control branch.
commit|thing|commit|提交|||A version-control commit.
pr|thing|pull request|合并请求||pull request,merge request|A pull or merge request.
repo|thing|repository|代码库||repository,repo|A code repository.
api|thing|API|接口||endpoint,api endpoint|An API.
db|thing|database|数据库|U+1F5C4|database|A database.
table|thing|table|表|||A table.
record|thing|record|记录项||row,entry|A record.
field|thing|field|字段||column,attribute|A field.
schema|thing|schema|模式|||A schema.
registry|thing|registry|注册表|||A registry.
message|thing|message|消息|U+1F4AC|msg,chat message|A message.
metric|thing|metric|指标|U+1F4C8|kpi,measurement|A metric.
config|thing|configuration|配置项||settings,config|Configuration.
env|thing|environment|环境||environment|An environment.
server|thing|server|服务器||host,machine|A server.
service|thing|service|服务|||A service.
model|thing|model|模型||llm|A model.
prompt|thing|prompt|提示词|||A prompt.
context|thing|context|上下文||context window|Context.
memory|thing|memory|记忆||notes|Memory.
tool|thing|tool|工具|U+1F6E0|function|A tool.
key|thing|key|密钥|U+1F511|api key,token|A key.
access|thing|access|访问权||permission,rights|Access or permission.
account|thing|account|账户|||An account.
email|thing|email|电子邮件|U+2709|mail|An email.
link|thing|link|链接|U+1F517|url,hyperlink|A link.
image|thing|image|图像|U+1F5BC|picture,photo|An image.
audio|thing|audio|音频|||Audio.
video|thing|video|视频|||Video.
text|thing|text|文本|||Text.
summary|thing|summary|摘要|||A summary.
question|thing|question|问题项|U+2753||A question.
idea|thing|idea|想法|U+1F4A1|suggestion|An idea.
option|thing|option|选项||alternative|An option.
decision|thing|decision|决定项|||A decision.
cost|thing|cost|成本|U+1F4B2|price,spend|Cost.
budget|thing|budget|预算|||A budget.
money|thing|money|资金|U+1F4B0|funds|Money.
time|thing|time|时间|U+23F1|duration,latency|Time.
version|thing|version|版本||release number|A version.
change|thing|change|变更||modification|A change.
diff|thing|diff|差异|||A difference between versions.
feature|thing|feature|功能|U+1F9E9|capability|A feature.
spec|thing|specification|规范||specification,requirements|A specification.
rule|thing|rule|规则||constraint|A rule.
limit|thing|limit|限制||quota,cap|A limit.
rate|thing|rate|速率||throughput,speed|A rate.
token|thing|tokens|词元||tokens|Model tokens.
meeting|thing|meeting|会议||call,sync meeting|A meeting.
item|thing|item|条目|||An item.
status|thing|status|状态||state of,current state|The current state of something.
event|thing|event|事件||incident,occurrence|An event.
note|thing|note|备注||remark,annotation|A note.
source|thing|source|来源||origin data,provenance|A source.
chart|thing|chart|图表||graph,plot|A chart.
total|quality|total|总计||sum,overall|Total.
average|quality|average|平均||mean|Average.
trend|thing|trend|趋势|||A trend over time.
increase|action|increase|增加||raise,grow|Increase something.
decrease|action|decrease|减少||lower,reduce,cut|Decrease something.
comment|thing|comment|评论|||A comment.
feedback|thing|feedback|反馈|||Feedback.
prod|thing|production|生产环境||production,live|The production environment.
staging|thing|staging|预发布环境||stage environment|The staging environment.
cpu|thing|CPU|处理器||processor|CPU.
disk|thing|disk|磁盘||storage,drive|Disk storage.
network|thing|network|网络|||Network.
cache|thing|cache|缓存|||A cache.
queue|thing|queue|队列|||A queue.
ok|state|OK|正常|U+1F7E2|okay,fine,healthy|Working as expected.
fail|state|failed|失败|U+274C|failed,failing,broken,failure,failures|Failed.
pass|state|passed|通过||passed,passing,green|Passed.
pending|state|pending|待定|U+1F7E1|queued|Not started or awaiting action.
running|state|running|运行中||in progress,ongoing|In progress.
done|state|done|已完成|U+2714|completed,finished|Completed.
blocked|state|blocked|受阻|U+26D4|stuck|Cannot proceed.
ready|state|ready|就绪||prepared|Ready.
partial|state|partial|部分||incomplete|Partly complete.
unknown|state|unknown|未知||unclear|Not known.
valid|state|valid|有效|||Valid.
invalid|state|invalid|无效|||Invalid.
new|state|new|新的|U+1F195|fresh|New.
stale|state|stale|过时||outdated,old|Out of date.
busy|state|busy|忙碌|||Occupied.
idle|state|idle|空闲|||Not busy.
late|state|late|延迟||overdue,delayed|Late.
available|state|available|可用|||Available.
high|quality|high|高|||High.
medium|quality|medium|中|||Medium.
low|quality|low|低|||Low.
more|quality|more|更多|||More.
less|quality|less|更少|||Less.
same|quality|same|相同|||Same.
different|quality|different|不同|||Different.
best|quality|best|最佳|||Best.
first|quality|first|第一|||First.
last|quality|last|最后|||Last.
next|quality|next|下一个|||Next.
prev|quality|previous|上一个||previous,prior|Previous.
fast|quality|fast|快|||Fast.
slow|quality|slow|慢|||Slow.
big|quality|large|大||large|Large.
small|quality|small|小|||Small.
exact|quality|exact|精确|||Exact.
approx|quality|approximate|近似||approximate,rough|Approximate.
likely|quality|likely|可能|||Likely.
required|quality|required|必需||mandatory|Required.
optional|quality|optional|可选|||Optional.
none|quality|none|无|||None.
some|quality|some|一些|||Some.
now|time|now|现在||right now,immediately|Now.
today|time|today|今天|||Today.
tomorrow|time|tomorrow|明天|||Tomorrow.
yesterday|time|yesterday|昨天|||Yesterday.
asap|time|as soon as possible|尽快||as soon as possible|As soon as possible.
soon|time|soon|很快|||Soon.
later|time|later|稍后|||Later.
eod|time|end of day|今日结束前||end of day|End of the current day.
eow|time|end of week|本周结束前||end of week|End of the current week.
never|time|never|从不|||Never.
urgent|flag|urgent|紧急|U+2757|asap priority|Treat as urgent.
all|flag|all|全部|||Applies to all items.
again|flag|again|再次|||Repeat.
dry|flag|dry run|试运行||dry run,simulate|Dry run: report what would happen without doing it.
quiet|flag|quiet|静默|||No progress messages; report only the result.
verbose|flag|verbose|详细|||Include details.
force|flag|force|强制|||Proceed even if checks fail.
draft|flag|draft|草稿|||Draft, not final.
async|flag|async|异步|||Do not wait; report later.
private|flag|private|私密|||Do not share beyond the parties.
bad_syntax|error|bad syntax|语法错误|||The message could not be parsed.
unknown_act|error|unknown act|未知动作|||The act is not in the spec.
unknown_concept|error|unknown concept|未知概念|||A concept code is not in the declared registries or session.
bad_literal|error|bad literal|字面值错误|||A literal is malformed.
bad_number|error|bad number|数字错误|||A number is not in canonical form or out of range.
unknown_unit|error|unknown unit|未知单位|||A quantity uses a unit that is not in the registry.
unknown_alias|error|unknown alias|未知别名|||An alias was used before DEF.
unknown_ref|error|unknown reference|未知引用|||A message reference does not match a known message id.
reserved_key|error|reserved key|保留键|||An extension key uses a reserved word.
duplicate_key|error|duplicate key|重复键|||A role or key appears twice in one frame.
bad_meta|error|bad meta|元数据错误|||A meta field is malformed.
missing_part|error|missing part|缺少部分|||A statement lacks a part its act requires.
bad_level|error|unsupported level|不支持的级别|||The receiver cannot use this level.
silent_downgrade|error|silent downgrade|静默降级|||A message used a lower level than negotiated without a dg reason.
bad_version|error|version mismatch|版本不匹配|||The peers do not share the same IOTA-1 version.
registry_mismatch|error|registry mismatch|注册表不匹配|||The receiver does not have the declared registry version.
too_big|error|too big|过大|||A limit was exceeded.
cannot|error|cannot do|无法执行|||The receiver cannot carry out the request.
not_found|error|not found|未找到|||The target does not exist.
denied|error|denied|被拒绝访问|||The receiver lacks access.
timeout|error|timed out|超时|||The operation took too long.
conflict|error|conflict|冲突|||The request conflicts with current state.
"""

UNITS = [
 ("ms","milliseconds","毫秒"),("s","seconds","秒"),("min","minutes","分钟"),("h","hours","小时"),
 ("d","days","天"),("wk","weeks","周"),("mo","months","月"),("y","years","年"),
 ("b","bytes","字节"),("kb","kilobytes","千字节"),("mb","megabytes","兆字节"),("gb","gigabytes","吉字节"),("tb","terabytes","太字节"),
 ("%","percent","百分比"),("x","times","倍"),("tok","tokens","词元"),
 ("usd","US dollars","美元"),("eur","euros","欧元"),("px","pixels","像素"),
]

RESERVED = {r[0] for r in ROLES} | {"true","false"}
concepts = []
seen = set()
for line in C.strip().splitlines():
    code, kind, en, zh, glyph, syn, gloss = line.split("|")
    assert code not in seen, code
    assert code not in RESERVED, code
    seen.add(code)
    rec = {"code": code, "kind": kind, "en": en, "zh": zh, "gloss": gloss}
    if glyph:
        ch = chr(int(glyph[2:], 16))
        unicodedata.name(ch)  # raises if unassigned
        rec["glyph"] = glyph
    if syn:
        rec["syn"] = [s.strip() for s in syn.split(",") if s.strip()]
    concepts.append(rec)

reg = {
  "registry": "core",
  "version": 1,
  "id": "core@1",
  "spec": "1.0.0-alpha.2",
  "status": "alpha",
  "rules": [
    "Codes are never reused with a different meaning.",
    "New versions only add codes; a message valid under core@N is valid under core@N+1.",
    "Retired codes stay listed with status deprecated.",
    "Glyphs are assigned Unicode code points used for display only; the line form always uses codes."
  ],
  "acts": [dict(code=a, en=e, zh=z, gloss=g) for a,e,z,g in ACTS],
  "roles": [dict(code=r, en=e, zh=z, en_t=et, zh_t=zt, gloss=g, order=i+1) for i,(r,e,z,et,zt,g) in enumerate(ROLES)],
  "units": [dict(code=u, en=e, zh=z) for u,e,z in UNITS],
  "concepts": concepts,
  "meta": [
    {"code":"id","gloss":"Message id, unique within the session.","en":"id","zh":"编号"},
    {"code":"re","gloss":"Id of the message this one answers.","en":"reply to","zh":"回复"},
    {"code":"from","gloss":"Sender.","en":"from","zh":"来自"},
    {"code":"to","gloss":"Receiver.","en":"to","zh":"发给"},
    {"code":"t","gloss":"Send time, RFC 3339 with zone.","en":"time","zh":"时间"},
    {"code":"v","gloss":"IOTA-1 version (HI only).","en":"version","zh":"版本"},
    {"code":"reg","gloss":"Registries in use, as name@version, comma separated.","en":"registries","zh":"注册表"},
    {"code":"lvl","gloss":"Levels the sender accepts (HI), or the level of a downgraded message.","en":"levels","zh":"级别"},
    {"code":"dg","gloss":"Reason code for a downgrade below the negotiated level.","en":"downgraded because","zh":"降级原因"},
    {"code":"tp","gloss":"W3C traceparent for tracing across agents.","en":"trace","zh":"追踪"},
    {"code":"hop","gloss":"Relay hop count, 0 to 255.","en":"hop","zh":"跳数"}
  ],
  "levels": [
    {"code":"line","gloss":"L0: the compact line.","en":"line","zh":"行"},
    {"code":"json","gloss":"L1: the JSON envelope.","en":"JSON","zh":"JSON"},
    {"code":"text","gloss":"L2: the natural-language gloss, for peers that read no IOTA-1.","en":"text","zh":"文本"}
  ],
  "warnings": [
    {"code":"not_nfc","gloss":"The line is not in Unicode NFC; the canonical form normalizes it.","en":"not NFC","zh":"非NFC"},
    {"code":"hidden_chars","gloss":"A text literal contains bidirectional controls or invisible format characters.","en":"hidden characters","zh":"隐藏字符"},
    {"code":"pua_text","gloss":"A text literal contains private-use characters, which carry no public meaning.","en":"private-use text","zh":"私用区文本"},
    {"code":"no_tz","gloss":"A date-time or time has no zone.","en":"no time zone","zh":"无时区"},
    {"code":"text_head","gloss":"A head is a text literal, not a registry concept.","en":"text head","zh":"文本主项"},
    {"code":"no_marker","gloss":"A line without the marker before any HI.","en":"no marker","zh":"无标记"}
  ],
  "limits": {"line_bytes": 4096, "statements": 32, "depth": 4, "list_items": 256}
}
json.dump(reg, open(sys.argv[1], "w", encoding="utf-8"), ensure_ascii=False, indent=1)
kinds = {}
for c in concepts: kinds[c["kind"]] = kinds.get(c["kind"],0)+1
print(len(concepts), "concepts", kinds, "glyphs:", sum(1 for c in concepts if "glyph" in c))
