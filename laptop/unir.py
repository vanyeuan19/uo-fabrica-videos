# Une los cuadros sueltos en un video limpio, sin sonido. blender -b --factory-startup -P unir.py -- <carpeta de cuadros> <salida.mp4> <fps>
import bpy, sys, os
d, sal, fps = sys.argv[sys.argv.index('--') + 1:][:3]; d = os.path.abspath(d)
F = sorted(x for x in os.listdir(d) if x.endswith('.png')); im = bpy.data.images.load(os.path.join(d, F[0])); W, H = im.size
s = bpy.context.scene; r = s.render; r.resolution_x, r.resolution_y, r.resolution_percentage = W, H, 100; r.fps = int(fps); r.fps_base = 1
se = s.sequence_editor_create(); tiras = se.strips if hasattr(se, 'strips') else se.sequences
t = tiras.new_image('c', os.path.join(d, F[0]), 1, 1)
for x in F[1:]: t.elements.append(x)
s.frame_start, s.frame_end = 1, len(F); s.view_settings.view_transform = 'Standard'; s.view_settings.look = 'None'
try: r.image_settings.media_type = 'VIDEO'
except AttributeError: pass
r.image_settings.file_format = 'FFMPEG'; g = r.ffmpeg; g.format = 'MPEG4'; g.codec = 'H264'; g.constant_rate_factor = 'PERC_LOSSLESS'; g.ffmpeg_preset = 'GOOD'; g.gopsize = 12; g.audio_codec = 'NONE'
r.use_file_extension = False; r.filepath = os.path.abspath(sal); bpy.ops.render.render(animation=True); print('UNIDOS', len(F), W, H, flush=True)
