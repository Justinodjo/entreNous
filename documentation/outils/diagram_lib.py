"""Mini-bibliothèque : décrit un diagramme une seule fois et l'exporte en .drawio (XML modifiable) et en PDF."""
import math
from xml.sax.saxutils import escape, quoteattr

from reportlab.lib.colors import HexColor, white, black
from reportlab.pdfbase import pdfmetrics
from reportlab.pdfbase.ttfonts import TTFont
from reportlab.pdfgen import canvas

pdfmetrics.registerFont(TTFont('DV', '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf'))
pdfmetrics.registerFont(TTFont('DVB', '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf'))

NAVY, RED, CYAN, SOFT, YEL, LAV = '#0E1260', '#E5262D', '#14C3DC', '#F4F4F8', '#FFF3BF', '#E4E6F7'
LINE_H = 16  # pas de ligne (px) pour les cartes à sections


class Node:
    def __init__(self, id, kind, x, y, w, h, text='', sections=None, fill=SOFT, stroke=NAVY, bold=False, dashed=False, font=12, color='#111111', align='center'):
        self.__dict__.update(locals())


class Edge:
    def __init__(self, src, tgt, label='', dashed=False, arrow='open', start='none', src_card='', tgt_card='', color=NAVY):
        self.__dict__.update(locals())


class Diagram:
    def __init__(self, name, title, subtitle=''):
        self.name, self.title, self.subtitle = name, title, subtitle
        self.nodes, self.edges, self._n = {}, [], 0

    # ------------------------------------------------------------------ construction
    def node(self, id, kind, x, y, w, h, text='', **kw):
        self.nodes[id] = Node(id, kind, x, y, w, h, text, **kw)
        return self.nodes[id]

    def card(self, id, x, y, w, title, *sections, fill=SOFT, stroke=NAVY, head=None):
        """Carte à sections (classe, entité, table) ; la hauteur est calculée."""
        h = 30 + sum(len(s) * LINE_H + 10 for s in sections)
        return self.node(id, 'card', x, y, w, h, title, sections=[list(s) for s in sections], fill=fill, stroke=stroke)

    def edge(self, src, tgt, label='', **kw):
        self.edges.append(Edge(src, tgt, label, **kw))

    def bounds(self):
        xs = [n.x + n.w for n in self.nodes.values()]
        ys = [n.y + n.h for n in self.nodes.values()]
        return max(xs) + 60, max(ys) + 60

    # ------------------------------------------------------------------ draw.io
    def _style(self, n):
        base = f'html=1;whiteSpace=wrap;fontSize={n.font};fontColor={n.color};strokeColor={n.stroke};fillColor={n.fill};'
        if n.dashed:
            base += 'dashed=1;'
        if n.bold:
            base += 'fontStyle=1;'
        k = n.kind
        if k == 'card':
            return base + 'rounded=0;align=left;verticalAlign=top;spacingLeft=8;spacingTop=4;spacingRight=6;'
        if k == 'rect':
            return base + 'rounded=0;'
        if k == 'round':
            return base + 'rounded=1;arcSize=18;'
        if k == 'ellipse':
            return base + 'ellipse;'
        if k == 'rhombus':
            return base + 'rhombus;'
        if k == 'actor':
            return 'shape=umlActor;verticalLabelPosition=bottom;verticalAlign=top;html=1;outlineConnect=0;fontStyle=1;fontSize=12;strokeColor=%s;fillColor=%s;' % (n.stroke, '#FFFFFF')
        if k == 'note':
            return base + 'shape=note;size=14;align=left;verticalAlign=top;spacingLeft=6;fillColor=#FFF3BF;strokeColor=#B08900;'
        if k == 'frame':
            return f'html=1;whiteSpace=wrap;fontSize=12;fontStyle=1;fontColor={n.stroke};strokeColor={n.stroke};fillColor=none;dashed=1;align=left;verticalAlign=top;spacingLeft=8;spacingTop=2;'
        if k == 'start':
            return 'ellipse;html=1;fillColor=#0E1260;strokeColor=#0E1260;'
        if k == 'end':
            return 'ellipse;html=1;shape=endState;fillColor=#0E1260;strokeColor=#0E1260;'
        if k == 'anchor':
            return 'ellipse;html=1;fillColor=#0E1260;strokeColor=#0E1260;'
        if k == 'cube':
            return base + 'shape=cube;size=14;darkOpacity=0.05;align=left;verticalAlign=top;spacingLeft=8;spacingTop=14;'
        if k == 'text':
            return f'text;html=1;fontSize={n.font};fontColor={n.color};align=center;verticalAlign=middle;'
        raise ValueError(k)

    def _value(self, n):
        if n.kind == 'card':
            out = f'<div style="text-align:center"><b>{escape(n.text)}</b></div>'
            for s in n.sections:
                out += '<hr size="1">' + '<br>'.join(s)
            return out
        if n.kind in ('note', 'cube') and '\n' in n.text:
            return '<br>'.join(escape(t) for t in n.text.split('\n'))
        if n.kind in ('anchor',):
            return ''
        return escape(n.text).replace('\n', '<br>')

    def to_drawio(self):
        W, H = self.bounds()
        out = ['<mxfile host="app.diagrams.net" agent="generer_diagrammes.py" version="24.7.0" type="device">',
               f'<diagram id="{self.name}" name="{escape(self.title)}">',
               f'<mxGraphModel dx="1400" dy="900" grid="1" gridSize="10" guides="1" tooltips="1" connect="1" arrows="1" fold="1" page="1" pageScale="1" pageWidth="{int(W)}" pageHeight="{int(H)}" math="0" shadow="0">',
               '<root><mxCell id="0"/><mxCell id="1" parent="0"/>']
        for n in self.nodes.values():
            val = n.text if n.kind == 'card' and False else self._value(n)
            out.append(f'<mxCell id={quoteattr(n.id)} value={quoteattr(val)} style={quoteattr(self._style(n))} vertex="1" parent="1">'
                       f'<mxGeometry x="{n.x}" y="{n.y}" width="{n.w}" height="{n.h}" as="geometry"/></mxCell>')
        for i, e in enumerate(self.edges):
            eid = f'e{i}'
            end = {'open': 'open', 'filled': 'block', 'hollow': 'block', 'none': 'none'}[e.arrow]
            st = f'edgeStyle=none;html=1;rounded=0;strokeColor={e.color};fontSize=11;endArrow={end};endFill={0 if e.arrow in ("hollow", "open") else 1};startArrow={ {"none": "none", "diamond": "diamond", "hollow": "block"}[e.start] };startFill=0;'
            if e.dashed:
                st += 'dashed=1;'
            out.append(f'<mxCell id="{eid}" value={quoteattr(escape(e.label))} style={quoteattr(st)} edge="1" parent="1" source={quoteattr(e.src)} target={quoteattr(e.tgt)}>'
                       '<mxGeometry relative="1" as="geometry"/></mxCell>')
            for j, (card, pos) in enumerate(((e.src_card, -0.82), (e.tgt_card, 0.82))):
                if card:
                    out.append(f'<mxCell id="{eid}c{j}" value={quoteattr(escape(card))} style="edgeLabel;html=1;align=center;verticalAlign=middle;resizable=0;points=[];fontSize=12;fontStyle=1;fontColor=#E5262D;labelBackgroundColor=#FFFFFF;" vertex="1" connectable="0" parent="{eid}">'
                               f'<mxGeometry x="{pos}" relative="1" as="geometry"><mxPoint y="-12" as="offset"/></mxGeometry></mxCell>')
        out += ['</root>', '</mxGraphModel>', '</diagram>', '</mxfile>']
        return '\n'.join(out)

    # ------------------------------------------------------------------ PDF
    def to_pdf(self, path):
        import re
        W, H = self.bounds()
        top = 70
        c = canvas.Canvas(path, pagesize=(W, H + top))
        c.setTitle(self.title)
        Y = lambda y: H - y  # repère haut-gauche -> PDF ; la marge haute (top) est réservée au titre
        c.setFillColor(HexColor(NAVY)); c.setFont('DVB', 18); c.drawString(30, H + top - 34, self.title)
        if self.subtitle:
            c.setFont('DV', 10); c.setFillColor(HexColor('#3A3D52')); c.drawString(30, H + top - 52, self.subtitle)

        def wrap(text, width, font='DV', size=11):
            lines = []
            for para in text.split('\n'):
                cur = ''
                for word in para.split(' '):
                    t = (cur + ' ' + word).strip()
                    if pdfmetrics.stringWidth(t, font, size) <= width or not cur:
                        cur = t
                    else:
                        lines.append(cur); cur = word
                lines.append(cur)
            return lines

        def strip(s):
            s = re.sub(r'<hr[^>]*>', '', s)
            return re.sub(r'<[^>]+>', '', s).replace('&lt;', '<').replace('&gt;', '>').replace('&amp;', '&')

        def centre_text(n, lines, size, font='DV'):
            total = len(lines) * (size + 3)
            y = n.y + n.h / 2 - total / 2 + size
            for ln in lines:
                c.setFont(font, size); c.drawCentredString(n.x + n.w / 2, Y(y), ln); y += size + 3

        # cadres d'abord (arrière-plan)
        order = sorted(self.nodes.values(), key=lambda n: 0 if n.kind == 'frame' else 1)
        for n in order:
            c.setStrokeColor(HexColor(n.stroke)); c.setLineWidth(1.2)
            fill = HexColor(n.fill)
            k = n.kind
            if k == 'frame':
                c.setDash(6, 4); c.rect(n.x, Y(n.y + n.h), n.w, n.h, stroke=1, fill=0); c.setDash()
                c.setFillColor(HexColor(n.stroke)); c.setFont('DVB', 11); c.drawString(n.x + 8, Y(n.y + 15), n.text)
                continue
            if k == 'anchor':
                c.setFillColor(HexColor(NAVY)); c.circle(n.x + n.w / 2, Y(n.y + n.h / 2), 2.5, stroke=0, fill=1); continue
            if k == 'start':
                c.setFillColor(HexColor(NAVY)); c.circle(n.x + n.w / 2, Y(n.y + n.h / 2), n.w / 2, stroke=0, fill=1); continue
            if k == 'end':
                cx, cy = n.x + n.w / 2, Y(n.y + n.h / 2)
                c.setFillColor(white); c.circle(cx, cy, n.w / 2, stroke=1, fill=1); c.setFillColor(HexColor(NAVY)); c.circle(cx, cy, n.w / 2 - 5, stroke=0, fill=1); continue
            if k == 'actor':
                cx = n.x + n.w / 2; c.setStrokeColor(HexColor(NAVY)); c.setLineWidth(1.6)
                c.circle(cx, Y(n.y + 9), 8, stroke=1, fill=0)
                c.line(cx, Y(n.y + 17), cx, Y(n.y + 42)); c.line(cx - 14, Y(n.y + 26), cx + 14, Y(n.y + 26))
                c.line(cx, Y(n.y + 42), cx - 12, Y(n.y + 60)); c.line(cx, Y(n.y + 42), cx + 12, Y(n.y + 60))
                c.setFillColor(HexColor(NAVY)); c.setFont('DVB', 11); c.drawCentredString(cx, Y(n.y + n.h + 12), n.text); continue
            c.setFillColor(fill)
            if k in ('rect', 'card', 'cube', 'note'):
                c.rect(n.x, Y(n.y + n.h), n.w, n.h, stroke=1, fill=1)
            elif k == 'round':
                c.roundRect(n.x, Y(n.y + n.h), n.w, n.h, 10, stroke=1, fill=1)
            elif k == 'ellipse':
                c.ellipse(n.x, Y(n.y + n.h), n.x + n.w, Y(n.y), stroke=1, fill=1)
            elif k == 'rhombus':
                p = c.beginPath(); p.moveTo(n.x + n.w / 2, Y(n.y)); p.lineTo(n.x + n.w, Y(n.y + n.h / 2)); p.lineTo(n.x + n.w / 2, Y(n.y + n.h)); p.lineTo(n.x, Y(n.y + n.h / 2)); p.close(); c.drawPath(p, stroke=1, fill=1)
            c.setFillColor(HexColor(n.color))
            if k == 'card':
                c.setFont('DVB', 11); c.drawCentredString(n.x + n.w / 2, Y(n.y + 18), n.text)
                y = n.y + 26
                for s in n.sections:
                    c.setStrokeColor(HexColor(n.stroke)); c.setLineWidth(0.8); c.line(n.x, Y(y), n.x + n.w, Y(y))
                    y += 4
                    for ln in s:
                        raw = strip(ln)
                        underline = '<u>' in ln
                        c.setFont('DVB' if '<b>' in ln else 'DV', 9.5)
                        c.drawString(n.x + 8, Y(y + 11), raw)
                        if underline:
                            wd = pdfmetrics.stringWidth(raw, 'DV', 9.5); c.setLineWidth(0.7); c.line(n.x + 8, Y(y + 13), n.x + 8 + wd, Y(y + 13))
                        y += LINE_H
                    y += 6
            elif k in ('note', 'cube'):
                lines = wrap(n.text, n.w - 16, 'DV', 10)
                y = n.y + (22 if k == 'cube' else 8)
                c.setFont('DV', 10)
                for ln in lines:
                    c.drawString(n.x + 8, Y(y + 10), ln); y += 13
            elif k != 'text':
                size = n.font - 1
                lines = wrap(n.text, n.w - (30 if k in ('ellipse', 'rhombus') else 14), 'DVB' if n.bold else 'DV', size)
                centre_text(n, lines, size, 'DVB' if n.bold else 'DV')
            else:
                centre_text(n, wrap(n.text, n.w, 'DV', n.font - 1), n.font - 1)

        def clip(n, tx, ty):
            cx, cy = n.x + n.w / 2, n.y + n.h / 2
            dx, dy = tx - cx, ty - cy
            if dx == 0 and dy == 0:
                return cx, cy
            sx = (n.w / 2) / abs(dx) if dx else 1e9
            sy = (n.h / 2) / abs(dy) if dy else 1e9
            t = min(sx, sy)
            if n.kind in ('ellipse',):
                t = 1 / math.sqrt((dx / (n.w / 2)) ** 2 + (dy / (n.h / 2)) ** 2)
            elif n.kind in ('rhombus',):
                t = 1 / (abs(dx) / (n.w / 2) + abs(dy) / (n.h / 2))
            elif n.kind == 'actor':
                return cx, n.y + 30
            return cx + dx * t, cy + dy * t

        for e in self.edges:
            a, b = self.nodes[e.src], self.nodes[e.tgt]
            acx, acy, bcx, bcy = a.x + a.w / 2, a.y + a.h / 2, b.x + b.w / 2, b.y + b.h / 2
            x1, y1 = clip(a, bcx, bcy); x2, y2 = clip(b, acx, acy)
            c.setStrokeColor(HexColor(e.color)); c.setLineWidth(1.1)
            if e.dashed:
                c.setDash(5, 3)
            c.line(x1, Y(y1), x2, Y(y2)); c.setDash()
            ang = math.atan2(y2 - y1, x2 - x1)
            def head(x, y, angle, hollow):
                L = 10
                p = c.beginPath(); p.moveTo(x, Y(y))
                p.lineTo(x - L * math.cos(angle - 0.4), Y(y - L * math.sin(angle - 0.4)))
                p.lineTo(x - L * math.cos(angle + 0.4), Y(y - L * math.sin(angle + 0.4))); p.close()
                c.setFillColor(white if hollow else HexColor(e.color)); c.drawPath(p, stroke=1, fill=1)
            def open_head(x, y, angle):
                L = 10
                c.line(x, Y(y), x - L * math.cos(angle - 0.4), Y(y - L * math.sin(angle - 0.4)))
                c.line(x, Y(y), x - L * math.cos(angle + 0.4), Y(y - L * math.sin(angle + 0.4)))
            if e.arrow == 'filled': head(x2, y2, ang, False)
            elif e.arrow == 'hollow': head(x2, y2, ang, True)
            elif e.arrow == 'open': open_head(x2, y2, ang)
            if e.start == 'hollow': head(x1, y1, ang + math.pi, True)
            elif e.start == 'diamond': head(x1, y1, ang + math.pi, True)
            mx, my = (x1 + x2) / 2, (y1 + y2) / 2
            if e.label:
                c.setFont('DV', 8.5); wd = pdfmetrics.stringWidth(e.label, 'DV', 8.5)
                c.setFillColor(white); c.rect(mx - wd / 2 - 2, Y(my) - 4, wd + 4, 11, stroke=0, fill=1)
                c.setFillColor(HexColor('#222222')); c.drawCentredString(mx, Y(my) - 1, e.label)
            for card, t in ((e.src_card, 0.14), (e.tgt_card, 0.86)):
                if card:
                    px, py = x1 + (x2 - x1) * t, y1 + (y2 - y1) * t
                    nx, ny = -math.sin(ang) * 11, math.cos(ang) * 11
                    c.setFont('DVB', 9.5); c.setFillColor(HexColor(RED)); c.drawCentredString(px + nx, Y(py + ny) - 3, card)
        c.showPage(); c.save()
