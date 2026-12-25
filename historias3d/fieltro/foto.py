import bpy, math, sys, time; sys.path.insert(0, '.')
import muneco as M; from muneco import *
M.PELUSA = float(sys.argv[3]) if len(sys.argv) > 3 else 1; limpiar(); sc = bpy.context.scene
quien = sys.argv[1].split(','); n = len(quien)
for i, q in enumerate(quien):
    P = muneco(dict(REPARTO[q], loc=((i-(n-1)/2)*.92, 0, 0))); ab = (.9, .15, 0, .6, .3)[i % 5]
    for k in P['boca']: k.value = ab
    P['cabeza'].rotation_euler = (0, .06*(-1)**i, .12*(-1)**i); P['hombroI'].rotation_euler = (-.7, -.5, 0); P['codoI'].rotation_euler = (-1.3, 0, 0)
v = malla('piso', [(-9, -5, 0), (9, -5, 0), (9, 3, 0), (-9, 3, 0), (9, 3, 7), (-9, 3, 7)], [(0, 1, 2, 3), (3, 2, 4, 5)], None, fieltro('#3f6a76', esc=.4))
def area(loc, rot, e, tam, col):
    l = bpy.data.lights.new('l', 'AREA'); l.energy = e; l.size = tam; l.color = lin(col)[:3]; o = pon(bpy.data.objects.new('l', l)); o.location = loc; o.rotation_euler = rot
area((-2.4, -3, 3.4), (.85, 0, -.65), 260, 1.8, '#ffe2b8'); area((3, -2.2, 2), (1.1, 0, .95), 110, 2.5, '#c4d8ff'); area((0, 2.3, 3.2), (-.9, 0, 0), 90, 1.5, '#ffd9a0')
w = bpy.data.worlds.new('w'); sc.world = w; w.use_nodes = True; w.node_tree.nodes['Background'].inputs[0].default_value = (.05, .07, .11, 1)
c = bpy.data.cameras.new('c'); co = pon(bpy.data.objects.new('c', c)); sc.camera = co; c.lens = 50; d = float(sys.argv[4]) if len(sys.argv) > 4 else 1.6*n+2.2
co.location = (0, -d, 1.05); co.rotation_euler = (math.radians(88.5), 0, 0)
sc.render.engine = 'CYCLES'; cy = sc.cycles; cy.device = 'CPU'; cy.samples = 24; cy.use_denoising = True; cy.denoiser = 'OPENIMAGEDENOISE'; cy.max_bounces = 5; sc.view_settings.view_transform = 'AgX'; sc.view_settings.look = 'AgX - Medium High Contrast'
sc.render.resolution_percentage = int(sys.argv[5]) if len(sys.argv) > 5 else 100; sc.render.resolution_x = 1100 if n > 1 else 720; sc.render.resolution_y = 760 if n > 1 else 960; sc.render.filepath = sys.argv[2]; sc.render.image_settings.file_format = 'JPEG'
t = time.time(); bpy.ops.render.render(write_still=True); print('SEG', time.time()-t)
