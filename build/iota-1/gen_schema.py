import json, sys
reg = json.load(open(sys.argv[1], encoding='utf-8'))
ROLES = [r['code'] for r in reg['roles']]
ACTS = [a['code'] for a in reg['acts']]
D = '#/$defs/'
def ref(n): return {'$ref': D + n}
typed = lambda key, schema: {'type': 'object', 'required': [key], 'additionalProperties': False, 'properties': {key: schema}}
frame_props = {'head': ref('head'), 'neg': {'const': True}, 'obj': ref('value')}
for r in ROLES:
    frame_props[r] = ref('value')
frame_props['ext'] = {'type': 'object', 'minProperties': 1,
                      'propertyNames': {'pattern': '^[a-z][a-z0-9_]*$', 'not': {'enum': ROLES}},
                      'additionalProperties': ref('value')}
frame_props['flags'] = {'type': 'array', 'minItems': 1, 'uniqueItems': True, 'items': ref('code')}
schema = {
    '$schema': 'https://json-schema.org/draft/2020-12/schema',
    '$id': 'https://justaniota.com/iota-1/envelope.schema.json',
    'title': 'IOTA-1 L1 envelope, version 1.0.0-alpha.2',
    'description': 'The JSON form (L1) of an IOTA-1 message. It converts losslessly to and from the L0 line. Rules this schema cannot express: numbers must be plain decimals whose JavaScript string form round-trips exactly (no exponents, no -0, at most 15 significant digits); dates must exist; frames nest at most 4 deep; concept codes must exist in the declared registries; text is NFC. Use the reference validator for those checks.',
    'type': 'object',
    'required': ['iota', 'msg'],
    'additionalProperties': False,
    'properties': {
        'iota': {'const': 1},
        'msg': {'type': 'array', 'minItems': 1, 'maxItems': 32, 'items': ref('statement')},
        'id': ref('msgId'), 're': ref('msgId'),
        'from': ref('party'), 'to': ref('party'),
        't': {'type': 'string', 'pattern': r'^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}(:\d{2}(\.\d{1,9})?)?(Z|[+-]\d{2}:\d{2})$'},
        'v': {'type': 'string', 'pattern': r'^(0|[1-9]\d*)\.(0|[1-9]\d*)\.(0|[1-9]\d*)(-[0-9A-Za-z.-]+)?$'},
        'reg': {'type': 'array', 'minItems': 1, 'uniqueItems': True, 'items': {'type': 'string', 'pattern': '^[a-z][a-z0-9_]*@[1-9][0-9]*$'}},
        'lvl': {'type': 'array', 'minItems': 1, 'uniqueItems': True, 'items': {'enum': [l['code'] for l in reg['levels']]}},
        'dg': {'type': 'string', 'pattern': '^[a-z][a-z0-9_]*$'},
        'tp': {'type': 'string', 'pattern': '^[0-9a-f]{2}-[0-9a-f]{32}-[0-9a-f]{16}-[0-9a-f]{2}$'},
        'hop': {'type': 'integer', 'minimum': 0, 'maximum': 255},
    },
    '$defs': {
        'msgId': {'type': 'string', 'pattern': '^[A-Za-z0-9][A-Za-z0-9._-]{0,63}$'},
        'party': {'type': 'string', 'pattern': '^[A-Za-z0-9][A-Za-z0-9._:@/-]{0,127}$'},
        'code': {'type': 'string', 'pattern': r'^[a-z][a-z0-9_]*(\.[a-z][a-z0-9_]*)?$', 'not': {'enum': ROLES + ['true', 'false']},
                 'description': 'A registry concept code, or ns.code from a declared registry, or x.code defined in the session.'},
        'number': {'type': 'number', 'description': 'A plain decimal; see the envelope description.'},
        'text': typed('text', {'type': 'string'}),
        'id': typed('id', {'type': 'string', 'pattern': '^[A-Za-z0-9](?:[A-Za-z0-9_:/@-]|\\.(?!\\.))*$'}),
        'alias': typed('alias', {'type': 'string', 'pattern': '^[a-z][a-z0-9_]*$'}),
        'ref': typed('ref', {'type': 'string', 'pattern': '^[A-Za-z0-9][A-Za-z0-9._-]{0,63}$'}),
        'qty': {'type': 'object', 'required': ['qty', 'unit'], 'additionalProperties': False,
                'properties': {'qty': ref('number'), 'unit': {'type': 'string', 'pattern': '^([a-z]+|%)$'}}},
        'time': typed('time', {'type': 'string', 'pattern': r'^(\d{4}-\d{2}-\d{2}(T\d{2}:\d{2}(:\d{2}(\.\d{1,9})?)?(Z|[+-]\d{2}:\d{2})?)?|\d{2}:\d{2}(:\d{2})?(Z|[+-]\d{2}:\d{2})?)$'}),
        'range': {'type': 'object', 'required': ['range'], 'additionalProperties': False,
                  'description': 'a..b in the line: numbers, quantities with the same unit, dates, date-times or times; a date-time may end at a time on the same day.',
                  'properties': {'range': {'type': 'array', 'minItems': 2, 'maxItems': 2, 'items': {'oneOf': [ref('number'), ref('qty'), ref('time')]}}}},
        'atom': {'oneOf': [{'type': 'null', 'description': 'The asked slot (? in the line); ASK only.'}, {'type': 'boolean'}, ref('number'), ref('code'),
                           ref('text'), ref('id'), ref('alias'), ref('ref'), ref('qty'), ref('time'), ref('range'), ref('frame')]},
        'value': {'oneOf': [ref('atom'), {'type': 'array', 'minItems': 2, 'maxItems': 256, 'items': ref('atom')}]},
        'head': {'oneOf': [ref('code'), ref('text'), ref('id'), ref('alias'), ref('ref')]},
        'frame': {'type': 'object', 'required': ['head'], 'additionalProperties': False, 'properties': frame_props,
                  'description': 'A nested frame: written ( head ... ) in the line.'},
        'statement': {'type': 'object', 'required': ['act'], 'additionalProperties': False,
                      'properties': dict({'act': {'enum': ACTS}}, **frame_props),
                      'dependentRequired': {'obj': ['head'], 'neg': ['head']}},
    },
}
schema['$defs']['frame']['dependentRequired'] = {'neg': ['head']}
json.dump(schema, open(sys.argv[2], 'w', encoding='utf-8'), ensure_ascii=False, indent=1)
print('schema written')
