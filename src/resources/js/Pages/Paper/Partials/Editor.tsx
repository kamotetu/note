import { forwardRef, InputHTMLAttributes, useEffect, useRef, useState } from 'react';
import Quill from 'quill';
import { motion, AnimatePresence } from "framer-motion";
import FileInput from '@/Components/FileInput';
import TextInput from '@/Components/TextInput';
import ImageResize from '@progalaxyelabs/quill-image-resize-module';
import axios from 'axios';

type Props = InputHTMLAttributes<HTMLInputElement> & {
    readOnly: boolean;
    default_value?: string | null;
    setData: any;
    uploadFileRouteName: string;
    uploadUrlRouteName: string;
};

Quill.register('modules/imageResize', ImageResize);
// Editor is an uncontrolled React component
const Editor = forwardRef<Quill | null, Props>(
    (
        {
            readOnly,
            default_value,
            setData,
            uploadFileRouteName,
            uploadUrlRouteName
        },
        ref
    ) => {
        const containerRef = useRef<HTMLDivElement | null>(null);
        const defaultValueRef = useRef(default_value);
        const quillRef = useRef<Quill | null>(null); // quillのインスタンスを保持するref
        const quillEditorIndexRef = useRef(0);
        const [clickImage, setClickImage] = useState(false);

        let quill_editor_index = 0;


        if (!(ref && 'current' in ref)) {
            return;
        }
        if (!(quillRef && 'current' in quillRef)) {
            return;
        }
        useEffect(() => {
            ref.current?.enable(!readOnly);
        }, [ref, readOnly]);

        useEffect(() => {
            const container = containerRef.current;
            if (!container) {
                return ;
            }

            const editorContainer = container.appendChild(
                container.ownerDocument.createElement('div'),
            );

            const quill = new Quill(editorContainer, {
                modules: {
                    toolbar: {
                        container: '#toolbar',
                        handlers: {
                            undo: undoChange,
                            redo: redoChange,
                            imageCustome: onImage,
                        }
                    },
                    imageResize: {

                    }
                },
                theme: 'snow',
                placeholder: "",
            });

            ref.current = quill;
            quillRef.current = quill;

            if (defaultValueRef.current) {
                quill.root.innerHTML = defaultValueRef.current;
                setData('editor_content', quill.root.innerHTML);
            }

            quill.on('text-change', function () {
                setData('editor_content', quill.root.innerHTML);
            });

            function undoChange() {
                quill.history.undo();
            }

            function redoChange() {
                quill.history.redo();
            }

            function onImage (e: unknown) {
                if (quill) {
                    const range = quill.getSelection();
                    if (!range) {
                        return;
                    }
                    quill_editor_index = range.index;
                    quillEditorIndexRef.current = quill_editor_index;
                    quill.setSelection(quill_editor_index);
                    setClickImage(true);
                }
            }

            return () => {
                ref.current = null;
                container.innerHTML = '';
            };
        }, [ref]);

        const closeImageModal = () => {
            setClickImage(false);
            if (quillRef.current) {
                quillRef.current.setSelection(quillEditorIndexRef.current);
            }
        };

        const [imageFileStyle, setImageFileStyle] = useState({opacity: '1'});

        const setFile = (file: any) => {
            setImageFileStyle({opacity: '0.5'});
            let formData = new FormData();
            formData.append('image_file', file);
            axios.post(route(uploadFileRouteName), formData, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            })
            .then((res) => {
                if (quillRef.current) {
                    let selection = quillRef.current.getSelection(true);
                    let cursor_index = selection.index;
                    quillRef.current.insertEmbed(cursor_index, 'image', res.data.image_url);
                    quillRef.current.setSelection(cursor_index + 1);
                }
                setClickImage(false);
            }).catch((error) => {
                console.log(error);
                setClickImage(false);
            }).finally(() => {
                setImageFileStyle({opacity: '1'})
            });
        }

        const [imageUrl, setImageUrl] = useState("");

        const uploadUrl = () => {
            let formData = new FormData();
            formData.append('image_url', imageUrl);
            axios.post(route(uploadUrlRouteName), formData, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            })
            .then((res) => {
                if (quillRef.current) {
                    let selection = quillRef.current.getSelection(true);
                    let cursor_index = selection.index;
                    quillRef.current.insertEmbed(cursor_index, 'image', res.data.image_url);
                    quillRef.current.setSelection(cursor_index + 1);
                }
                setClickImage(false);
            }).catch((error) => {
                console.log(error);
                setClickImage(false);
            }).finally(() => {
                setImageFileStyle({opacity: '1'})
            });
        }

        return (
            <div>
                {/* カスタムツールバー */}
                <div id="toolbar" className="sticky top-0 z-10 bg-gray-100 bg-white">
                    <div className="ql-formats">
                        <button className="ql-header" value="1">H1</button>
                        <button className="ql-header" value="2">H2</button>
                        <button className="ql-header" value="3">H3</button>
                        {/* <button className="ql-header !w-auto !flex items-center justify-center h-full leading-normal" value="">H普</button> */}
                    </div>
                    {/* <div className="ql-formats"></div> */}
                    <div className="ql-formats">
                        <select className="ql-size" defaultValue={""}>
                            <option value="small">文字 小</option>
                            <option value="">文字 普通</option>
                            <option value="large">文字 大</option>
                            <option value="huge">文字 特大</option>
                        </select>
                    </div>

                    <div className="ql-formats">
                        <select className="ql-color"></select>
                        <select className="ql-background"></select>
                    </div>
                    <div className="ql-formats">
                        <button className="ql-bold"></button>
                        <button className="ql-italic"></button>
                        <button className="ql-underline"></button>
                        <button className="ql-strike"></button>
                        <button className="ql-clean"></button>
                    </div>
                    <div className="ql-formats">
                        <button className="ql-align" value="justify"></button>
                        <button className="ql-align" value=""></button>
                        <button className="ql-align" value="center"></button>
                        <button className="ql-align" value="right"></button>
                    </div>
                    <div className="ql-formats">
                        <button className="ql-indent" value="+1"></button>
                        <button className="ql-indent" value="-1"></button>
                    </div>
                    <div className="ql-formats">
                        <button className="ql-list" value="ordered"></button>
                        <button className="ql-list" value="bullet"></button>
                    </div>
                    <div className="ql-formats">
                        <button className="ql-link"></button>
                        <button
                            className="ql-imageCustome"
                            id="ql_imageCustome"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                            data-bs-auto-close="outside"
                        >
                            <svg viewBox="0 0 18 18"> <rect className="ql-stroke" height="10" width="12" x="3" y="4"></rect> <circle className="ql-fill" cx="6" cy="7" r="1"></circle> <polyline className="ql-even ql-fill" points="5 12 5 11 7 9 8 10 11 7 13 9 13 12 5 12"></polyline> </svg>
                        </button>
                        <button className="ql-video"></button>
                    </div>
                    <div className="ql-formats">
                        <button className="ql-undo">
                            <CustomUndo />
                        </button>
                        <button className="ql-redo">
                            <CustomRedo />
                        </button>
                    </div>

                </div>

                {/* エディター本体 */}
                <div
                    ref={containerRef}
                    className="bg-white"
                ></div>
                {/* モーダル表示 */}
                <AnimatePresence>
                    {clickImage && (
                        <motion.div
                            className="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-40"
                            initial={{ opacity: 0 }}
                            animate={{ opacity: 1 }}
                            exit={{ opacity: 0 }}
                            transition={{ duration: 0.3 }}
                            onClick={closeImageModal}
                        >
                        <motion.div
                            className="bg-white p-6 rounded-lg shadow-lg w-96"
                            initial={{ opacity: 0, scale: 0.9 }}
                            animate={{ opacity: 1, scale: 1 }}
                            exit={{ opacity: 0, scale: 0.9 }}
                            transition={{ duration: 0.3 }}
                            onClick={(e) => e.stopPropagation()}
                        >
                            <h3 className="text-lg font-semibold text-center mb-4">
                                ファイルアップロード
                            </h3>

                            <div className="space-y-4">
                                {/* URL フォーム */}
                                <div className="flex items-center gap-2">
                                    <TextInput
                                        type="text"
                                        className="block w-64 flax-auto p-2 border rounded"
                                        value={imageUrl}
                                        onChange={(e) => setImageUrl(e.target.value)}
                                        placeholder="画像URLを入力"
                                    />
                                    <button
                                        className="bg-blue-500 px-2 flex-auto py-2 rounded text-white hover:bg-blue-600 w-auto"
                                        onClick={(e) => uploadUrl()}
                                        type="button"
                                    >
                                    送信
                                    </button>
                                </div>
                            <div id="custome_image_url_messages_area"></div>

                            {/* ファイルアップロード */}
                            <div className="text-left">
                                <label
                                    htmlFor="image_file"
                                    className="px-4 py-2 bg-indigo-500 text-white rounded cursor-pointer hover:bg-indigo-600 inline-block"
                                    style={imageFileStyle}
                                    >
                                ファイルを選択
                                </label>
                                <FileInput
                                    id="image_file"
                                    accept="image/png,image/jpeg,image/jpg"
                                    onChange={(e: React.ChangeEvent<HTMLInputElement>) => setFile(e.target.files?.[0])}
                                    className="hidden"
                                />
                                <p className="text-sm text-gray-500 mt-1">jpeg,png,jpg</p>
                            </div>
                            <div id="custome_image_file_messages_area"></div>
                            </div>
                        </motion.div>
                        </motion.div>
                    )}
                    </AnimatePresence>

            </div>
        );
    },
);

const CustomUndo = () => (
    <svg viewBox="0 0 18 18">
        <polygon className="ql-fill ql-stroke" points="6 10 4 12 2 10 6 10" />
        <path
            className="ql-stroke"
            d="M8.09,13.91A4.6,4.6,0,0,0,9,14,5,5,0,1,0,4,9"
        />
    </svg>
);

// Redo button icon component for Quill editor
const CustomRedo = () => (
    <svg viewBox="0 0 18 18">
        <polygon
            className="ql-fill ql-stroke"
            points="12 10 14 12 16 10 12 10"
        />
        <path
            className="ql-stroke"
            d="M9.91,13.91A4.6,4.6,0,0,1,9,14a5,5,0,1,1,5-5"
        />
    </svg>
);

Editor.displayName = 'Editor';

export default Editor;