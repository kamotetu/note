import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { PageProps, PaperProps } from '@/types';
import { Head, useForm } from '@inertiajs/react';
import { FormEventHandler, useRef, useState } from 'react';
import Editor from '../Partials/Editor';
import Quill from 'quill';
import 'quill/dist/quill.snow.css';
import PrimaryButton from '@/Components/PrimaryButton';
import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import TextInput from '@/Components/TextInput';

export default function Edit({
    auth,
    paper
}: PageProps<{ auth: {}, paper?: PaperProps | null }>) {
    const quillRef = useRef<Quill>(null)
    const { data, setData, post, errors, processing } = useForm({
        title: paper ? paper.title : '',
        editor_content: paper ? paper.html : '',
        paper_id: paper ? paper.id : '',
    });
    const [sended, setSended] = useState(false);
    const submit = (e: React.FormEvent<HTMLFormElement>) => {
        let url = paper ? route ('paper.html.update') : route('paper.html.create');
        setSended(false);
        e.preventDefault();
        post(url, {
            onSuccess: function (e) {
                setSended(true);
            },
            onError: function (e) {
                setSended(true);
            }
        });
    };

    return (
        <AuthenticatedLayout
            header={
                <h2 className="text-xl font-semibold leading-tight text-gray-800">
                    ページ作成
                </h2>
            }
        >
            <Head title="ページ作成" />

            <form
                onSubmit={submit}
            >
                <div className="py-12">
                    <div className="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
                        <div className="mt-2">
                            <InputLabel
                                htmlFor="title"
                            >
                                タイトル<span className="text-red-500">*</span>
                            </InputLabel>
                                
                            <TextInput
                                id="title"
                                className="mt-1 block w-full"
                                value={data.title ?? ''}
                                onChange={(e) => setData('title', e.target.value)}
                                isFocused
                            />
                            <InputError className="mt-2" message={errors.title} />
                        </div>
                        <div className="mt-2">
                            <Editor
                                ref={quillRef}
                                readOnly={false}
                                default_value={data.editor_content}
                                setData={setData}
                                uploadFileRouteName="paper.html.upload.image_file"
                                uploadUrlRouteName="paper.html.upload.image_url"
                            />
                            <InputError className="mt-2" message={errors.editor_content} />
                        </div>
                        <div className="flex items-center gap-4 mt-2">
                            <PrimaryButton
                                disabled={processing}
                            >{paper ? '更新' : '登録'}</PrimaryButton>
                        </div>
                    </div>
                </div>
            </form>
            
        </AuthenticatedLayout>
    );
}
