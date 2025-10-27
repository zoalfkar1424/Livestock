import React, {useState} from 'react'
import classnames from 'classnames'
import {Controller, useForm} from 'react-hook-form'
import { useSelector } from 'react-redux'
import Cleave from 'cleave.js/react'
import 'cleave.js/dist/addons/cleave-phone.us'
import {
  FormGroup,
  Label,
  Button,
  Form,
  Input,
  Modal,
  ModalHeader,
  ModalBody,
  ModalFooter,
  InputGroupAddon,
  InputGroup,
  InputGroupText, Row, Col
} from 'reactstrap'
import _ from "lodash"

import {trans} from '@utils'
import {ButtonSpinner, ErrorMessages} from '@src/components'
import CustomFormGroup from "@src/components/helpers/CustomFormGroup"
import InputContainer from "@src/components/helpers/InputContainer"

import {
  _addArea, _addBreeder,
  _addGovernorate,
  _addResponsible, _addVillage,
  _editResponsibleInfo,
  _getAllAreasWithQ, _getAllBreedersWithQ,
  _getAllGovernoratesWithQ, _getAllVillagesWithQ
} from "../../../redux/actions"
import UploadProfileImage from "../../../components/UploadProfileImage"
import Select from "react-select"
import MultiBehaviourAsyncCreatableSelect from "../../../../../components/MultiBehaviourAsyncCreatableSelect"

const BasicInfoModal = (props) => {

  const loading = useSelector(state => state.app.loading)
  const { errors, handleSubmit, control, getValues, trigger, register, unregister, setValue } = useForm()
  const isEditAction = props?.data?.id > 0
  const [open, setOpen] = useState(true)
  const [valErrors, setValErrors] = useState({})
  const [governorate, setGovernorate] = useState(isEditAction && props?.data?.governorate ? {label:props?.data?.governorate?.name, value:props?.data?.governorate?.id} : '')
  const [area, setArea] = useState(isEditAction && props?.data?.area ? {label:props?.data?.area?.name, value:props?.data?.area?.id} : '')
  const [village, setVillage] = useState(isEditAction && props?.data?.village ? {label:props?.data?.village?.name, value:props?.data?.village?.id} : '')
  const [breeder, setBreeder] = useState(isEditAction && props?.data?.breeder ? {label:props?.data?.breeder?.name, value:props?.data?.breeder?.id} : '')

  const _close = () => {
    setOpen(false)
    props.onClose()
  }

  const onSubmit = async () => {
    const data = getValues()
    const cond = await trigger()
    if (!cond) {
      return
    }
    setValErrors({})
    if (_.isEmpty(data.password)) {
      delete data.password
    }
    data.governorate_id = data?.governorate_id?.value
    data.mobile = data?.phone
    if (isEditAction) {
      _editResponsibleInfo(
        {id:props.data.id, ...data},
        () => {
          props.successCallback()
          _close()
        },
        (err) => {
          if (err) {
            const arr = {}
            for (const f in err) {
              if (err[f] !== null) arr[f] = err[f][0]
            }
            setValErrors(arr)
          }
        }
      )
    } else {
      _addResponsible(
        data,
        () => {
          props.successCallback()
          _close()
        },
        (err) => {
          if (err) {
            const arr = {}
            for (const f in err) {
              if (err[f] !== null) arr[f] = err[f][0]
            }
            setValErrors(arr)
          }
        }
      )
    }
  }

  return (
    <Form action='/' className='flex-grow-1 d-flex flex-column' onSubmit={handleSubmit(onSubmit)}>
      <Modal
        scrollable
        isOpen={open}
        toggle={_close}
        unmountOnClose={true}
        backdrop={true}
        contentClassName='p-0'
        className={'modal-lg'}
      >
        <ModalHeader toggle={_close}>
          {trans(isEditAction ? 'user.actions.editResponsible' : 'user.actions.addResponsible')}
        </ModalHeader>
        <ModalBody className='flex-grow-1 pb-sm-0 pb-3 modal-body'>
          <FormGroup>
            <UploadProfileImage name={'image'} defaultValue={_.get(props, 'data.image')} register={register} setValue={setValue} rules={{type:['jpg', 'png']}}/>
          </FormGroup>
          <Row>
            <Col md={6}>
              <FormGroup>
                <Label className='form-label' for='fname'>
                  {trans('user.fname')}
                </Label>
                <Controller
                  as={Input}
                  control={control}
                  autoFocus
                  type='text'
                  placeholder='John'
                  id='fname'
                  name='fname'
                  rules={{
                    required: trans('user.validation.required')
                  }}
                  defaultValue={_.get(props, 'data.fname') ?? ''}
                  className={classnames({ 'is-invalid': errors['fname'] || _.get(valErrors, 'fname')})}
                />
                <ErrorMessages valErrors={valErrors} errors={errors} name={'fname'} />
              </FormGroup>
            </Col>
            <Col md={6}>
              <FormGroup>
                <Label className='form-label' for='mname'>
                  {trans('user.mname')}
                </Label>
                <Controller
                  as={Input}
                  control={control}
                  type='text'
                  placeholder='John'
                  id='mname'
                  name='mname'
                  rules={{
                    required: trans('user.validation.required')
                  }}
                  defaultValue={_.get(props, 'data.mname') ?? ''}
                  className={classnames({ 'is-invalid': errors['mname'] || _.get(valErrors, 'mname')})}
                />
                <ErrorMessages valErrors={valErrors} errors={errors} name={'mname'} />
              </FormGroup>
            </Col>
            <Col md={6}>
              <FormGroup>
                <Label className='form-label' for='lname'>
                  {trans('user.lname')}
                </Label>
                <Controller
                  as={Input}
                  control={control}
                  type='text'
                  placeholder='John'
                  id='lname'
                  name='lname'
                  rules={{
                    required: trans('user.validation.required')
                  }}
                  defaultValue={_.get(props, 'data.lname') ?? ''}
                  className={classnames({ 'is-invalid': errors['lname'] || _.get(valErrors, 'lname')})}
                />
                <ErrorMessages valErrors={valErrors} errors={errors} name={'lname'} />
              </FormGroup>
            </Col>
            <Col md={6}>
              <FormGroup>
                <Label className='form-label' for='national_number'>
                  الرقم الوطني
                </Label>
                <Controller
                  as={Input}
                  control={control}
                  type='text'
                  placeholder=''
                  id='national_number'
                  name='national_number'
                  rules={{
                    required: trans('user.validation.required')
                  }}
                  defaultValue={_.get(props, 'data.national_number') ?? ''}
                  className={classnames({ 'is-invalid': errors['national_number'] || _.get(valErrors, 'national_number')})}
                />
                <ErrorMessages valErrors={valErrors} errors={errors} name={'national_number'} />
              </FormGroup>
            </Col>
            <Col md={6}>
              <FormGroup>
                <Label className='form-label' for='phone'>
                  رقم الهاتف
                </Label>
                <InputGroup className={classnames('input-group-merge', { 'is-invalid': errors['phone'] || _.get(valErrors, 'phone')})}>
                  {/*<InputGroupAddon addonType='prepend'>*/}
                  {/*  <InputGroupText>*/}
                  {/*    SY (+963)*/}
                  {/*  </InputGroupText>*/}
                  {/*</InputGroupAddon>*/}
                  <Controller
                    as={Cleave}
                    id='phone'
                    name='phone'
                    control={control}
                    className={'form-control'}
                    defaultValue={_.get(props, 'data.phone') ? _.get(props, 'data.phone') : ''}
                    placeholder='041 2222 222'
                    options={{ phone: true, phoneRegionCode: 'SY' }}
                    rules={{
                      required: trans('user.validation.required')
                    }}
                  />
                </InputGroup>
                <ErrorMessages valErrors={valErrors} errors={errors} name={'phone'} />
              </FormGroup>
            </Col>
            <Col md={6}>
              <CustomFormGroup title={trans('user.governorate')}>
                <InputContainer
                    control={control}
                    type={'async-select'}
                    name={'governorate_id'}
                    cacheOptions
                    defaultOptions
                    loadOptions={_getAllGovernoratesWithQ}
                    defaultValue={governorate}
                    rules={{required: trans('user.validation.required')}}
                />
              </CustomFormGroup>
            </Col>
            {/*<Col md={6}>*/}
            {/*  <FormGroup>*/}
            {/*    <Label className='form-label' for='mobile'>*/}
            {/*      الهاتف الجوال*/}
            {/*    </Label>*/}
            {/*    <InputGroup className={classnames('input-group-merge', { 'is-invalid': errors['mobile'] || _.get(valErrors, 'mobile')})}>*/}
            {/*      <InputGroupAddon addonType='prepend'>*/}
            {/*        <InputGroupText>*/}
            {/*          SY (+963)*/}
            {/*        </InputGroupText>*/}
            {/*      </InputGroupAddon>*/}
            {/*      <Controller*/}
            {/*        as={Cleave}*/}
            {/*        id='mobile'*/}
            {/*        name='mobile'*/}
            {/*        control={control}*/}
            {/*        className={'form-control'}*/}
            {/*        defaultValue={_.get(props, 'data.mobile') ? _.get(props, 'data.mobile').replace('+963', '') : ''}*/}
            {/*        placeholder='1 234 567 8900'*/}
            {/*        options={{ phone: true, phoneRegionCode: 'SY' }}*/}
            {/*        rules={{*/}
            {/*          required: trans('user.validation.required')*/}
            {/*        }}*/}
            {/*      />*/}
            {/*    </InputGroup>*/}
            {/*    <ErrorMessages valErrors={valErrors} errors={errors} name={'mobile'} />*/}
            {/*  </FormGroup>*/}
            {/*</Col>*/}
            <Col md={6}>
              <FormGroup>
                <Label className='form-label' for='password'>
                  {trans('user.password')}
                </Label>
                <Controller
                  as={Input}
                  control={control}
                  type='password'
                  id='new-password'
                  name='password'
                  placeholder={trans('user.password')}
                  rules={{
                    validate: {
                      required:value => (isEditAction || value.length > 0) || trans('user.validation.required'),
                      strong: value => ((isEditAction && value.length === 0) || value.length > 7) || trans('user.validation.mustBe8')
                    }
                  }}
                  defaultValue={''}
                  className={classnames({ 'is-invalid': errors['password'] || _.get(valErrors, 'password') })}
                />
                <ErrorMessages valErrors={valErrors} errors={errors} name={'password'} />
              </FormGroup>
            </Col>
            <Col md={6}>
              <FormGroup>
                <Label className='form-label' for='address'>
                  {trans('user.inputs.address')}
                </Label>
                <Controller
                  as={Input}
                  control={control}
                  type='text'
                  placeholder={trans('user.inputs.address')}
                  id='address'
                  name='address'
                  rules={{
                    // required: trans('user.validation.required')
                  }}
                  defaultValue={_.get(props, 'data.address') ?? ''}
                  className={classnames({ 'is-invalid': errors['address'] || _.get(valErrors, 'address') })}
                />
                <ErrorMessages valErrors={valErrors} errors={errors} name={'address'} />
              </FormGroup>
            </Col>
            <Col md={6}>
              <FormGroup>
                <Label className='form-label' for='email'>
                  {trans('user.email')}
                </Label>
                <Controller
                  as={Input}
                  control={control}
                  type='email'
                  placeholder={trans('user.email')}
                  id='email'
                  name='email'
                  rules={{
                    // required: trans('user.validation.required')
                  }}
                  defaultValue={_.get(props, 'data.email') ?? ''}
                  className={classnames({ 'is-invalid': errors['email'] || _.get(valErrors, 'email') })}
                />
                <ErrorMessages valErrors={valErrors} errors={errors} name={'email'} />
              </FormGroup>
            </Col>
            <Col md={12}>
              <CustomFormGroup>
                <InputContainer
                  inline
                  type='checkbox'
                  id='is-viewer-checkbox'
                  label={trans('user.isViewer')}
                  name='is_viewer'
                  defaultChecked={_.get(props, 'data.is_viewer', false)}
                  innerRef={register()}
                />
              </CustomFormGroup>
            </Col>
          </Row>
        </ModalBody>
        <ModalFooter className='justify-content-center'>
          <Button.Ripple type='submit' className='flex-grow-1' onClick={onSubmit} color='primary' disabled={loading}>
            { loading ? <ButtonSpinner/> : null}
            <span>{trans('gen.actions.save')}</span>
          </Button.Ripple>
          <Button.Ripple type='button' className='flex-grow-1' color='secondary' disabled={loading} onClick={_close}>
            <span>{trans('gen.actions.cancel')}</span>
          </Button.Ripple>
        </ModalFooter>
      </Modal>
    </Form>
  )
}

export default BasicInfoModal

