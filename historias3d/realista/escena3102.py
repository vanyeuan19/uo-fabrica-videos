# «La mitad de la cobija», escena final: amanece, ya no llueve y los dos miran por la ventana. 10 s. Usa el mismo cuarto de la escena 3101.
import sys, os, math
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from escena3101 import *
from perro import perro
TOMAS = [(0, 10.0)]
for o in lluvia + corren: o.hide_render = True
for o in D.objects:
    if o.name.startswith('casa'): o.hide_render = True
    if o.name.startswith('foco'): o.hide_render = True
for l in D.lights:
    if l.type == 'POINT': l.energy = 0
# cielo de amanecer, cerros y neblina
ci = N('cielo'); v = ci.coord(); x = ci.a('SeparateXYZ'); ci.l(v, x.inputs[0]); h = ci.mate('DIVIDE', ci.mate('ADD', x.outputs[2], 8.), 44.); nu = ci.ruido(ci.coord((.035, 1, .16)), 1.6, 6, .55); c = ci.rampa(h, [(.14, (1., .36, .08)), (.32, (1., .48, .17)), (.52, (.72, .40, .32)), (.95, (.17, .24, .42))]); c = ci.mezcla(ci.rampa(nu, [(.50, 0), (.72, .65)]), c, (1., .52, .26)); ci.pon(color=(0, 0, 0), emi=c, emis=1.05)
nuevo('cielo', [(-90, 120, -20), (90, 120, -20), (90, 120, 60), (-90, 120, 60)], [(0, 1, 2, 3)], ci.m, False)
for k, (y, al, cc) in enumerate(((100, 5.2, (.62, .27, .13)), (78, 2.6, (.25, .11, .075)), (58, .2, (.07, .06, .06)))):
    ps = [(X, y, al + 3.4 * noise.noise(Vector((X * .035, k * 9, 0))) + .9 * noise.noise(Vector((X * .16, k * 5, 2))) + (.35 * noise.noise(Vector((X * 1.1, k, 4))) if k == 2 else 0)) for X in range(-80, 81)]; n = len(ps); nuevo('cerro', ps + [(p[0], y, -25) for p in ps], [(i, i + 1, n + i + 1, n + i) for i in range(n - 1)], luzmat('cerro%d' % k, cc, .9), False)
solm = foco(-9, 95, 9.3, 1.9, (1., .74, .42), 26)
bg.inputs[0].default_value = (.42, .36, .40, 1); bg.inputs[1].default_value = .45
luna.data.energy = 3000; luna.data.color = (1., .52, .22); luna.location = (-4.5, 9, 7.5); luna.rotation_euler = (Vector((.4, -.5, 1.6)) - luna.location).to_track_quat('-Z', 'Y').to_euler(); lampara.data.energy = 90; rell.data.energy = 130; rell.data.color = (.62, .72, 1.)
P = perro(M); P['todo'].location = (1.42, .05, .10); P['todo'].rotation_euler = (0, 0, .10); P['todo'].scale = (.98,) * 3; G['todo'].location = (-1.12, -.10, .10); mac.location = (3.4, 2.0, 0)
def cuadro(t):
    b = math.sin(t * 2 * math.pi / 3.3); G['cuerpo'].scale = (1 + .012 * b, 1 + .01 * b, 1 + .004 * b); d = math.sin(t * 2 * math.pi / 2.6 + 1); P['cuerpo'].scale = (1 + .012 * d, 1 + .012 * d, 1 + .004 * d)
    # el perro se recarga; el gato lo mira, lo piensa y se recarga tambien
    re = suave(t, 1.6, 3.4); ga = suave(t, 5.8, 7.6); mi = suave(t, 3.7, 4.5) * (1 - suave(t, 5.2, 6.0))
    P['cabeza'].rotation_euler = (-.05 + .03 * math.sin(t * .9), -.34 * re, .10 * math.sin(t * .6)); P['cabeza'].location = (-.20 * re, .52, 4.10 - .05 * re + .012 * d); P['todo'].rotation_euler = (0, -.045 * re, .10)
    for o, sx in zip(P['orejas'], (-1, 1)): o.rotation_euler = (.04 * math.sin(t * 1.7), .06 * sx * math.sin(t * 1.3) + .10 * re, 0)
    P['cola'].rotation_euler = (0, 0, .15 + (.10 + .34 * suave(t, 7.0, 8.0)) * math.sin(t * 9.))
    G['cabeza'].location = (.10 * ga, .44, 3.05 - .04 * ga + .012 * b); G['cabeza'].rotation_euler = (-.03, .26 * ga, -.62 * mi + .05 * math.sin(t * .5) * (1 - mi)); G['todo'].rotation_euler = (0, .05 * ga, 0)
    tic = lambda a: math.sin(math.pi * min(1, max(0, (t - a) / .22))) ** 2
    for o, sx in zip(G['orejas'], (-1, 1)): o.rotation_euler = (-.10, sx * (.30 + .14 * mi), -sx * .30 + .45 * (tic(2.9) if sx > 0 else tic(4.9)))
    pt_ = []
    for i in range(12): k = i / 11; mv = .26 * math.sin(t * 1.3 - k * 2.4) * k ** 2.2; pt_.append((-.25 - 1.45 * k ** .8 - .2 * math.sin(k * 5) * k, -.98 - .55 * math.sin(k * 2.3) + mv * .5, .17 + max(0, .55 * k ** 5 + mv * .9 * k)))
    G['cola'](pt_); solm.location.z = 9.3 + .10 * t
    q = suave(t, -1.5, 12.); mira(cam, va(q, 0, 1, (.35, -13.0, 3.6), (.30, -15.4, 4.0)), va(q, 0, 1, (.28, .4, 3.2), (.26, .4, 3.65)), t, .010, (.1, -.5, 2.6)); cam.data.lens = 50; cam.data.dof.aperture_fstop = .30

if __name__ == '__main__':
    fuera, A, B, P_, ESC, MU = sys.argv[1], int(sys.argv[2]), int(sys.argv[3]), int(sys.argv[4]), int(sys.argv[5]), int(sys.argv[6]); os.makedirs(fuera, exist_ok=True); s = salida(ESC, MU); s.cycles.transparent_max_bounces = 12
    import time
    for f in range(A, B, P_):
        z = time.time(); cuadro(f / FPS); s.render.filepath = os.path.join(os.path.abspath(fuera), f'{f:05d}.png'); bpy.ops.render.render(write_still=True); print('CUADRO', f, round(time.time() - z, 1), flush=True)
